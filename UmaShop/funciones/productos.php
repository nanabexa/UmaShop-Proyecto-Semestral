<?php
// =====================================================================
// funciones/productos.php: lógica y SQL de productos y categorías
// (RF-03, RF-04, RF-09, RF-13, RF-14)
// =====================================================================

const INSIGNIAS = ['Nuevo', 'Top Ventas', 'Edición Limitada'];

// Ordenamientos permitidos. Usamos una "lista blanca" porque ORDER BY
// no admite parámetros preparados: así nadie puede inyectar SQL aquí.
const ORDENES_PRODUCTOS = [
    'destacados'  => 'p.id ASC',
    'precio_asc'  => 'p.precio ASC',
    'precio_desc' => 'p.precio DESC',
    'nombre_asc'  => 'p.nombre ASC',
    'nombre_desc' => 'p.nombre DESC',
];

function obtener_categorias($pdo)
{
    return $pdo->query('SELECT id, nombre FROM categorias ORDER BY id')->fetchAll();
}

// Categorías con cuántos productos activos tiene cada una (página Sobre nosotros)
function contar_productos_por_categoria($pdo)
{
    return $pdo->query('SELECT c.id, c.nombre, COUNT(p.id) AS total
                        FROM categorias c
                        LEFT JOIN productos p ON p.id_categoria = c.id AND p.activo = 1
                        GROUP BY c.id, c.nombre
                        ORDER BY c.id')->fetchAll();
}

function categoria_existe($pdo, $id)
{
    $consulta = $pdo->prepare('SELECT COUNT(*) FROM categorias WHERE id = ?');
    $consulta->execute([$id]);
    return $consulta->fetchColumn() > 0;
}

// Catálogo con búsqueda por texto, filtro por categoría y orden.
function buscar_productos($pdo, $texto = '', $id_categoria = 0, $orden = 'destacados', $incluir_inactivos = false)
{
    $sql = 'SELECT p.*, c.nombre AS categoria
            FROM productos p
            JOIN categorias c ON c.id = p.id_categoria
            WHERE 1 = 1';
    $parametros = [];

    if (!$incluir_inactivos) {
        $sql .= ' AND p.activo = 1';
    }
    if ($texto !== '') {
        $sql .= ' AND (p.nombre LIKE ? OR p.descripcion LIKE ?)';
        $parametros[] = '%' . $texto . '%';
        $parametros[] = '%' . $texto . '%';
    }
    if ($id_categoria > 0) {
        $sql .= ' AND p.id_categoria = ?';
        $parametros[] = $id_categoria;
    }
    $sql .= ' ORDER BY ' . (ORDENES_PRODUCTOS[$orden] ?? ORDENES_PRODUCTOS['destacados']);

    $consulta = $pdo->prepare($sql);
    $consulta->execute($parametros);
    return $consulta->fetchAll();
}

// Un producto por id (o null si no existe). Los inactivos solo para admin.
function obtener_producto($pdo, $id, $incluir_inactivos = false)
{
    $sql = 'SELECT p.*, c.nombre AS categoria
            FROM productos p JOIN categorias c ON c.id = p.id_categoria
            WHERE p.id = ?';
    if (!$incluir_inactivos) {
        $sql .= ' AND p.activo = 1';
    }
    $consulta = $pdo->prepare($sql);
    $consulta->execute([$id]);
    return $consulta->fetch() ?: null;
}

// Valida los datos de un producto (formulario o API).
// Devuelve [errores, datos_limpios].
function validar_producto($pdo, $datos)
{
    $errores = [];
    $limpio = [
        'nombre'       => trim((string) ($datos['nombre'] ?? '')),
        'descripcion'  => trim((string) ($datos['descripcion'] ?? '')),
        'precio'       => $datos['precio'] ?? '',
        'stock'        => $datos['stock'] ?? '',
        'id_categoria' => $datos['id_categoria'] ?? '',
        'imagen'       => trim((string) ($datos['imagen'] ?? '')),
        'insignia'     => trim((string) ($datos['insignia'] ?? '')),
        'activo'       => !empty($datos['activo']) ? 1 : 0,
    ];

    if ($limpio['nombre'] === '') {
        $errores['nombre'] = 'El nombre es obligatorio.';
    } elseif (mb_strlen($limpio['nombre']) > 120) {
        $errores['nombre'] = 'El nombre no puede pasar de 120 caracteres.';
    }

    if (!is_numeric($limpio['precio']) || $limpio['precio'] <= 0) {
        $errores['precio'] = 'El precio debe ser un número mayor que 0.';
    } else {
        $limpio['precio'] = round((float) $limpio['precio'], 2);
    }

    if (filter_var($limpio['stock'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        $errores['stock'] = 'El stock debe ser un número entero de 0 o más.';
    } else {
        $limpio['stock'] = (int) $limpio['stock'];
    }

    if (filter_var($limpio['id_categoria'], FILTER_VALIDATE_INT) === false || !categoria_existe($pdo, $limpio['id_categoria'])) {
        $errores['id_categoria'] = 'Selecciona una categoría válida.';
    } else {
        $limpio['id_categoria'] = (int) $limpio['id_categoria'];
    }

    // Solo el nombre del archivo, sin carpetas (evita rutas como ../../)
    if ($limpio['imagen'] !== '' && !preg_match('/^[A-Za-z0-9_\-]+\.(jpg|jpeg|png|webp|gif)$/i', $limpio['imagen'])) {
        $errores['imagen'] = 'Escribe solo el nombre del archivo, por ejemplo figura1.jpg (jpg, png, webp o gif).';
    }

    if ($limpio['insignia'] !== '' && !in_array($limpio['insignia'], INSIGNIAS, true)) {
        $errores['insignia'] = 'Insignia no válida.';
    }

    return [$errores, $limpio];
}

function crear_producto($pdo, $p)
{
    $consulta = $pdo->prepare('INSERT INTO productos (id_categoria, nombre, descripcion, precio, stock, imagen, insignia, activo)
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $consulta->execute([$p['id_categoria'], $p['nombre'], $p['descripcion'], $p['precio'], $p['stock'],
                        $p['imagen'] ?: null, $p['insignia'] ?: null, $p['activo']]);
    return (int) $pdo->lastInsertId();
}

function actualizar_producto($pdo, $id, $p)
{
    $consulta = $pdo->prepare('UPDATE productos SET id_categoria = ?, nombre = ?, descripcion = ?, precio = ?, stock = ?,
                               imagen = ?, insignia = ?, activo = ? WHERE id = ?');
    $consulta->execute([$p['id_categoria'], $p['nombre'], $p['descripcion'], $p['precio'], $p['stock'],
                        $p['imagen'] ?: null, $p['insignia'] ?: null, $p['activo'], $id]);
}

function desactivar_producto($pdo, $id)
{
    $consulta = $pdo->prepare('UPDATE productos SET activo = 0 WHERE id = ?');
    $consulta->execute([$id]);
}

function producto_tiene_ordenes($pdo, $id)
{
    $consulta = $pdo->prepare('SELECT COUNT(*) FROM orden_detalle WHERE id_producto = ?');
    $consulta->execute([$id]);
    return $consulta->fetchColumn() > 0;
}

// Regla de RF-09: si el producto aparece en órdenes NO se borra (se perdería
// el historial), solo se desactiva. Devuelve 'eliminado' o 'desactivado'.
function eliminar_o_desactivar_producto($pdo, $id)
{
    if (producto_tiene_ordenes($pdo, $id)) {
        desactivar_producto($pdo, $id);
        return 'desactivado';
    }
    $consulta = $pdo->prepare('DELETE FROM productos WHERE id = ?');
    $consulta->execute([$id]);
    return 'eliminado';
}

// URL de la imagen del producto, o la imagen por defecto si no hay archivo.
function url_imagen_producto($imagen)
{
    $archivo = basename((string) $imagen);
    if ($archivo !== '' && file_exists(__DIR__ . '/../imagenes/productos/' . $archivo)) {
        return url('imagenes/productos/' . rawurlencode($archivo));
    }
    return url('imagenes/sin-imagen.png');
}

// Datos públicos de un producto para la API (sin campos internos).
function producto_para_api($p)
{
    return [
        'id'           => (int) $p['id'],
        'nombre'       => $p['nombre'],
        'descripcion'  => $p['descripcion'],
        'precio'       => (float) $p['precio'],
        'stock'        => (int) $p['stock'],
        'id_categoria' => (int) $p['id_categoria'],
        'categoria'    => $p['categoria'] ?? null,
        'imagen'       => $p['imagen'],
        'imagen_url'   => url_imagen_producto($p['imagen']),
        'insignia'     => $p['insignia'],
        'activo'       => (bool) $p['activo'],
    ];
}

// ---------------------------------------------------------------------
// Exportación e importación (RF-13 y RF-14)
// ---------------------------------------------------------------------

// Exporta el catálogo activo con los campos pedidos: id, nombre, cantidad, precio.
function exportar_catalogo($pdo)
{
    $filas = $pdo->query('SELECT id, nombre, stock, precio FROM productos WHERE activo = 1 ORDER BY id')->fetchAll();
    $lista = [];
    foreach ($filas as $fila) {
        $lista[] = [
            'id'       => (int) $fila['id'],
            'nombre'   => $fila['nombre'],
            'cantidad' => (int) $fila['stock'],
            'precio'   => (float) $fila['precio'],
        ];
    }
    return $lista;
}

// Importa productos {id, nombre, precio}. Si el id ya existe se actualiza
// el nombre y el precio; si no existe se crea con valores por defecto.
// Devuelve un resumen con creados, actualizados y errores por fila.
function importar_productos($pdo, $lista)
{
    $resumen = ['creados' => 0, 'actualizados' => 0, 'errores' => []];
    $categoria_defecto = id_categoria_por_defecto($pdo);
    $cantidad_defecto = 0; // stock inicial si no se envía "cantidad"

    $pdo->beginTransaction();
    foreach ($lista as $indice => $fila) {
        $fila_n = $indice + 1;
        if (!is_array($fila)) {
            $resumen['errores'][] = "Fila $fila_n: debe ser un objeto JSON.";
            continue;
        }
        $id = $fila['id'] ?? null;
        $nombre = trim((string) ($fila['nombre'] ?? ''));
        $precio = $fila['precio'] ?? null;

        if (filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
            $resumen['errores'][] = "Fila $fila_n: el id debe ser un entero positivo.";
            continue;
        }
        if ($nombre === '' || mb_strlen($nombre) > 120) {
            $resumen['errores'][] = "Fila $fila_n: el nombre es obligatorio (máx. 120 caracteres).";
            continue;
        }
        if (!is_numeric($precio) || $precio <= 0) {
            $resumen['errores'][] = "Fila $fila_n: el precio debe ser un número mayor que 0.";
            continue;
        }

        if (obtener_producto($pdo, (int) $id, true)) {
            $consulta = $pdo->prepare('UPDATE productos SET nombre = ?, precio = ? WHERE id = ?');
            $consulta->execute([$nombre, round((float) $precio, 2), (int) $id]);
            $resumen['actualizados']++;
        } else {
            $cantidad = filter_var($fila['cantidad'] ?? $cantidad_defecto, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
            $consulta = $pdo->prepare('INSERT INTO productos (id, id_categoria, nombre, precio, stock) VALUES (?, ?, ?, ?, ?)');
            $consulta->execute([(int) $id, $categoria_defecto, $nombre, round((float) $precio, 2), $cantidad === false ? $cantidad_defecto : $cantidad]);
            $resumen['creados']++;
        }
    }
    $pdo->commit();
    return $resumen;
}

// Categoría por defecto para productos importados: "Accesorios" (o la primera).
function id_categoria_por_defecto($pdo)
{
    $consulta = $pdo->prepare('SELECT id FROM categorias WHERE nombre = ?');
    $consulta->execute(['Accesorios']);
    $id = $consulta->fetchColumn();
    return $id ? (int) $id : (int) $pdo->query('SELECT MIN(id) FROM categorias')->fetchColumn();
}
