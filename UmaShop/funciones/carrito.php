<?php
// =====================================================================
// funciones/carrito.php: carrito guardado en $_SESSION (RF-05)
// Formato: $_SESSION['carrito'] = [ id_producto => cantidad, ... ]
// Solo guardamos id y cantidad; precio y stock se leen siempre de la BD
// para que nadie pueda cambiar el precio desde el navegador.
// =====================================================================

function obtener_carrito()
{
    return $_SESSION['carrito'] ?? [];
}

function cantidad_en_carrito()
{
    return array_sum(obtener_carrito());
}

// Agrega unidades. Nunca deja superar el stock. Devuelve [tipo, mensaje].
function agregar_al_carrito($pdo, $id, $cantidad = 1)
{
    $producto = obtener_producto($pdo, $id);
    if (!$producto) {
        return ['error', 'El producto no existe.'];
    }
    if ($producto['stock'] <= 0) {
        return ['error', 'Producto agotado.'];
    }
    $actual = $_SESSION['carrito'][$id] ?? 0;
    $nueva = $actual + max(1, (int) $cantidad);

    if ($nueva > $producto['stock']) {
        $_SESSION['carrito'][$id] = (int) $producto['stock'];
        return ['aviso', 'Solo hay ' . $producto['stock'] . ' unidades disponibles de ' . $producto['nombre'] . '.'];
    }
    $_SESSION['carrito'][$id] = $nueva;
    return ['exito', 'Agregado: ' . $producto['nombre']];
}

// Cambia la cantidad de un producto (0 o menos = se elimina).
function cambiar_cantidad_carrito($pdo, $id, $cantidad)
{
    $cantidad = (int) $cantidad;
    if ($cantidad <= 0) {
        quitar_del_carrito($id);
        return ['exito', 'Producto eliminado del carrito.'];
    }
    $producto = obtener_producto($pdo, $id);
    if (!$producto) {
        quitar_del_carrito($id);
        return ['error', 'El producto ya no está disponible.'];
    }
    if ($cantidad > $producto['stock']) {
        $_SESSION['carrito'][$id] = (int) $producto['stock'];
        return ['aviso', 'Stock máximo alcanzado (' . $producto['stock'] . ').'];
    }
    $_SESSION['carrito'][$id] = $cantidad;
    return ['exito', 'Cantidad actualizada.'];
}

function quitar_del_carrito($id)
{
    unset($_SESSION['carrito'][$id]);
}

function vaciar_carrito()
{
    $_SESSION['carrito'] = [];
}

// Devuelve los productos del carrito con precio, subtotal y total.
// Si un producto se desactivó o bajó su stock, ajusta el carrito.
function detalle_carrito($pdo)
{
    $resultado = ['items' => [], 'total' => 0, 'cantidad' => 0];
    $carrito = obtener_carrito();
    if (!$carrito) {
        return $resultado;
    }

    // Crea "?, ?, ?" según cuántos productos haya (consulta preparada con IN)
    $marcas = implode(',', array_fill(0, count($carrito), '?'));
    $consulta = $pdo->prepare("SELECT id, nombre, precio, stock, imagen FROM productos WHERE activo = 1 AND id IN ($marcas)");
    $consulta->execute(array_keys($carrito));

    $productos = [];
    foreach ($consulta->fetchAll() as $fila) {
        $productos[$fila['id']] = $fila;
    }

    foreach ($carrito as $id => $cantidad) {
        if (!isset($productos[$id]) || $productos[$id]['stock'] <= 0) {
            quitar_del_carrito($id); // ya no se puede comprar
            continue;
        }
        $p = $productos[$id];
        $cantidad = min($cantidad, (int) $p['stock']);
        $_SESSION['carrito'][$id] = $cantidad;

        $p['cantidad'] = $cantidad;
        $p['subtotal'] = $p['precio'] * $cantidad;
        $resultado['items'][] = $p;
        $resultado['total'] += $p['subtotal'];
        $resultado['cantidad'] += $cantidad;
    }
    return $resultado;
}
