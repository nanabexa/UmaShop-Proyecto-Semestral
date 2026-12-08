<?php
// =====================================================================
// admin/producto_form.php: crear (sin id) o editar (?id=X) un producto (RF-09)
// =====================================================================
require_once __DIR__ . '/../includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */
requerir_admin();

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT) ?: null;
$errores = [];

// Valores iniciales del formulario
if ($id) {
    $producto = obtener_producto($pdo, $id, true);
    if (!$producto) {
        mostrar_error(404, 'El producto que quieres editar no existe.');
    }
} else {
    $producto = ['nombre' => '', 'descripcion' => '', 'precio' => '', 'stock' => 0, 'id_categoria' => '',
                 'imagen' => '', 'insignia' => '', 'activo' => 1];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();
    [$errores, $datos] = validar_producto($pdo, $_POST);
    if (!$errores) {
        if ($id) {
            actualizar_producto($pdo, $id, $datos);
            poner_mensaje('exito', 'Producto #' . $id . ' actualizado.');
        } else {
            $nuevo = crear_producto($pdo, $datos);
            poner_mensaje('exito', 'Producto #' . $nuevo . ' creado.');
        }
        redirigir(url('admin/productos.php'));
    }
    $producto = array_merge($producto, $datos); // conservar lo escrito
}

$categorias = obtener_categorias($pdo);
$titulo = $id ? 'Editar producto' : 'Nuevo producto';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/menu.php';
?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <form method="post" class="lg:col-span-2 tarjeta p-6 space-y-4" novalidate>
            <?= campo_csrf() ?>
            <h2 class="font-display font-extrabold text-lg flex items-center gap-2">
                <i class="fa-solid <?= $id ? 'fa-pen' : 'fa-circle-plus' ?> text-uma-rosa"></i>
                <?= $id ? 'Editar producto #' . (int) $id : 'Agregar producto' ?>
            </h2>

            <div>
                <label class="etiqueta" for="nombre">Nombre del artículo *</label>
                <input type="text" id="nombre" name="nombre" value="<?= e($producto['nombre']) ?>" maxlength="120" required class="campo" placeholder="Ej. Figura Chibi Sprint">
                <?php if (isset($errores['nombre'])): ?><p class="error-campo"><?= e($errores['nombre']) ?></p><?php endif; ?>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="etiqueta" for="id_categoria">Categoría *</label>
                    <select id="id_categoria" name="id_categoria" class="campo" required>
                        <option value="">Selecciona...</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= (int) $cat['id'] ?>" <?= (int) $producto['id_categoria'] === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errores['id_categoria'])): ?><p class="error-campo"><?= e($errores['id_categoria']) ?></p><?php endif; ?>
                </div>
                <div>
                    <label class="etiqueta" for="insignia">Insignia</label>
                    <select id="insignia" name="insignia" class="campo">
                        <option value="">Ninguna</option>
                        <?php foreach (INSIGNIAS as $insignia): ?>
                            <option <?= $producto['insignia'] === $insignia ? 'selected' : '' ?>><?= e($insignia) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errores['insignia'])): ?><p class="error-campo"><?= e($errores['insignia']) ?></p><?php endif; ?>
                </div>
                <div>
                    <label class="etiqueta" for="precio">Precio ($) *</label>
                    <input type="number" id="precio" name="precio" value="<?= e($producto['precio']) ?>" step="0.01" min="0.01" required class="campo">
                    <?php if (isset($errores['precio'])): ?><p class="error-campo"><?= e($errores['precio']) ?></p><?php endif; ?>
                </div>
                <div>
                    <label class="etiqueta" for="stock">Stock *</label>
                    <input type="number" id="stock" name="stock" value="<?= e($producto['stock']) ?>" step="1" min="0" required class="campo">
                    <?php if (isset($errores['stock'])): ?><p class="error-campo"><?= e($errores['stock']) ?></p><?php endif; ?>
                </div>
            </div>

            <div>
                <label class="etiqueta" for="imagen">Archivo de imagen</label>
                <input type="text" id="imagen" name="imagen" value="<?= e($producto['imagen']) ?>" class="campo" placeholder="figura1.jpg">
                <p class="text-xs texto-suave mt-1">Copia el archivo en <code>/imagenes/productos/</code> y escribe aquí solo su nombre. Si no existe se mostrará la imagen por defecto.</p>
                <?php if (isset($errores['imagen'])): ?><p class="error-campo"><?= e($errores['imagen']) ?></p><?php endif; ?>
            </div>

            <div>
                <label class="etiqueta" for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="4" class="campo"><?= e($producto['descripcion']) ?></textarea>
            </div>

            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="activo" value="1" class="accent-uma-rosa w-4 h-4" <?= $producto['activo'] ? 'checked' : '' ?>>
                Producto activo (visible en la tienda)
            </label>

            <div class="flex flex-col sm:flex-row gap-3 justify-end pt-2">
                <a href="<?= url('admin/productos.php') ?>" class="btn-secundario">Cancelar</a>
                <button type="submit" class="btn-primario"><i class="fa-solid fa-floppy-disk"></i> Guardar producto</button>
            </div>
        </form>

        <aside class="tarjeta p-6 h-fit">
            <p class="etiqueta">Vista previa de la imagen</p>
            <img src="<?= e(url_imagen_producto($producto['imagen'])) ?>" alt="Vista previa" class="w-full aspect-square object-cover rounded-2xl bg-pink-50" onerror="this.src='<?= url('imagenes/sin-imagen.png') ?>'">
            <p class="text-xs texto-suave mt-3">La vista previa se actualiza al guardar.</p>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
