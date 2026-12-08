<?php
// =====================================================================
// funciones/ordenes.php: compra, historial y entrega de órdenes
// (RF-06, RF-07, RF-10)
// =====================================================================

// Genera un código de retiro único: ENT- + 6 caracteres.
// Sin letras confusas (O, I, 0, 1) para que sea fácil de dictar en el local.
function generar_codigo_retiro($pdo)
{
    $caracteres = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $consulta = $pdo->prepare('SELECT COUNT(*) FROM ordenes WHERE codigo_retiro = ?');
    do {
        $codigo = 'ENT-';
        for ($i = 0; $i < 6; $i++) {
            $codigo .= $caracteres[random_int(0, strlen($caracteres) - 1)];
        }
        $consulta->execute([$codigo]);
    } while ($consulta->fetchColumn() > 0); // si ya existe, generamos otro
    return $codigo;
}

// Crea la orden a partir del carrito usando una TRANSACCIÓN:
// o se guarda todo (orden, detalle y descuento de stock) o no se guarda nada.
// Devuelve ['ok' => true, 'id' => ...] o ['ok' => false, 'error' => ...].
function crear_orden($pdo, $id_usuario, $carrito)
{
    if (!$carrito) {
        return ['ok' => false, 'error' => 'Tu carrito está vacío.'];
    }

    try {
        $pdo->beginTransaction();

        // 1) Validar stock. FOR UPDATE bloquea la fila hasta terminar, así dos
        //    compras al mismo tiempo no pueden vender la misma última unidad.
        $buscar = $pdo->prepare('SELECT id, nombre, precio, stock FROM productos WHERE id = ? AND activo = 1 FOR UPDATE');
        $lineas = [];
        $total = 0;
        foreach ($carrito as $id_producto => $cantidad) {
            $buscar->execute([$id_producto]);
            $producto = $buscar->fetch();
            if (!$producto) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Un producto de tu carrito ya no está disponible.'];
            }
            if ($cantidad > $producto['stock']) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'No hay stock suficiente de "' . $producto['nombre'] . '" (quedan ' . $producto['stock'] . ').'];
            }
            $lineas[] = ['id' => $producto['id'], 'cantidad' => $cantidad, 'precio' => $producto['precio']];
            $total += $producto['precio'] * $cantidad;
        }

        // 2) Crear la orden (estado "Pendiente" por defecto)
        $codigo_retiro = generar_codigo_retiro($pdo);
        $insertar = $pdo->prepare('INSERT INTO ordenes (codigo_retiro, id_usuario, total, estado) VALUES (?, ?, ?, ?)');
        $insertar->execute([$codigo_retiro, $id_usuario, $total, 'Pendiente']);
        $id_orden = (int) $pdo->lastInsertId();

        // 3) Código de orden CMP-AAAA-#### usando el id (que ya es único)
        $codigo_orden = sprintf('CMP-%s-%04d', date('Y'), $id_orden);
        $pdo->prepare('UPDATE ordenes SET codigo_orden = ? WHERE id = ?')->execute([$codigo_orden, $id_orden]);

        // 4) Guardar el detalle y descontar el inventario
        $detalle = $pdo->prepare('INSERT INTO orden_detalle (id_orden, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)');
        $descontar = $pdo->prepare('UPDATE productos SET stock = stock - ? WHERE id = ?');
        foreach ($lineas as $linea) {
            $detalle->execute([$id_orden, $linea['id'], $linea['cantidad'], $linea['precio']]);
            $descontar->execute([$linea['cantidad'], $linea['id']]);
        }

        $pdo->commit();
        return ['ok' => true, 'id' => $id_orden];
    } catch (PDOException $error) {
        $pdo->rollBack();
        return ['ok' => false, 'error' => 'No se pudo registrar la compra. Inténtalo de nuevo.'];
    }
}

// Órdenes de un usuario (más recientes primero), con resumen de artículos.
function obtener_ordenes_usuario($pdo, $id_usuario)
{
    $consulta = $pdo->prepare('SELECT * FROM ordenes WHERE id_usuario = ? ORDER BY fecha DESC');
    $consulta->execute([$id_usuario]);
    $ordenes = $consulta->fetchAll();
    foreach ($ordenes as &$orden) {
        $orden['resumen'] = resumen_articulos(obtener_detalle_orden($pdo, $orden['id']));
    }
    unset($orden); // se quita la referencia del foreach (&)
    return $ordenes;
}

// Una orden con el nombre del cliente (o null).
function obtener_orden($pdo, $id)
{
    $consulta = $pdo->prepare('SELECT o.*, u.nombre AS cliente, u.correo AS correo_cliente
                               FROM ordenes o JOIN usuarios u ON u.id = o.id_usuario
                               WHERE o.id = ?');
    $consulta->execute([$id]);
    return $consulta->fetch() ?: null;
}

function obtener_detalle_orden($pdo, $id_orden)
{
    $consulta = $pdo->prepare('SELECT d.cantidad, d.precio_unitario, p.nombre, p.imagen
                               FROM orden_detalle d JOIN productos p ON p.id = d.id_producto
                               WHERE d.id_orden = ?');
    $consulta->execute([$id_orden]);
    return $consulta->fetchAll();
}

// Texto corto: "1x Peluche..., 2x Llavero..."
function resumen_articulos($detalle)
{
    $partes = [];
    foreach ($detalle as $linea) {
        $partes[] = $linea['cantidad'] . 'x ' . $linea['nombre'];
    }
    return implode(', ', $partes);
}

// Lista para el admin. Busca por código de retiro, código de orden o cliente.
function listar_ordenes($pdo, $busqueda = '')
{
    $sql = 'SELECT o.*, u.nombre AS cliente FROM ordenes o JOIN usuarios u ON u.id = o.id_usuario';
    $parametros = [];
    if ($busqueda !== '') {
        $sql .= ' WHERE o.codigo_retiro LIKE ? OR o.codigo_orden LIKE ? OR u.nombre LIKE ?';
        $parametros = ['%' . $busqueda . '%', '%' . $busqueda . '%', '%' . $busqueda . '%'];
    }
    $sql .= ' ORDER BY o.fecha DESC';
    $consulta = $pdo->prepare($sql);
    $consulta->execute($parametros);
    $ordenes = $consulta->fetchAll();
    foreach ($ordenes as &$orden) {
        $orden['resumen'] = resumen_articulos(obtener_detalle_orden($pdo, $orden['id']));
    }
    unset($orden); // se quita la referencia del foreach (&)
    return $ordenes;
}

// Marca una orden como entregada SOLO una vez.
// Devuelve 'ok', 'ya_entregada' o 'no_existe'.
function marcar_entregada($pdo, $id)
{
    $orden = obtener_orden($pdo, $id);
    if (!$orden) {
        return 'no_existe';
    }
    if ($orden['estado'] === 'Entregado') {
        return 'ya_entregada';
    }
    // La condición estado = 'Pendiente' evita entregar dos veces aunque
    // dos administradores pulsen el botón al mismo tiempo.
    $consulta = $pdo->prepare("UPDATE ordenes SET estado = 'Entregado', fecha_entrega = NOW() WHERE id = ? AND estado = 'Pendiente'");
    $consulta->execute([$id]);
    return $consulta->rowCount() === 1 ? 'ok' : 'ya_entregada';
}

// Números para el panel de administración.
function estadisticas_admin($pdo)
{
    return [
        'productos'  => (int) $pdo->query('SELECT COUNT(*) FROM productos WHERE activo = 1')->fetchColumn(),
        'pendientes' => (int) $pdo->query("SELECT COUNT(*) FROM ordenes WHERE estado = 'Pendiente'")->fetchColumn(),
        'entregadas' => (int) $pdo->query("SELECT COUNT(*) FROM ordenes WHERE estado = 'Entregado'")->fetchColumn(),
        'agotados'   => (int) $pdo->query('SELECT COUNT(*) FROM productos WHERE activo = 1 AND stock = 0')->fetchColumn(),
        'clientes'   => (int) $pdo->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'cliente'")->fetchColumn(),
    ];
}
