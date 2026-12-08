<?php
// =====================================================================
// admin/productos.php: listado de productos (RF-09)
// La tabla se carga con fetch() desde la API propia /api/productos.php
// (ver js/admin-productos.js). Así esta pantalla CONSUME la API.
// =====================================================================
require_once __DIR__ . '/../includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */
requerir_admin();

$categorias = obtener_categorias($pdo);
$titulo = 'Inventario de productos';
$scripts_extra = ['js/admin-productos.js'];
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/menu.php';
?>
    <div class="tarjeta overflow-hidden"
         id="panel-productos"
         data-api="<?= url('api/productos.php') ?>"
         data-editar="<?= url('admin/producto_form.php') ?>"
         data-eliminar="<?= url('admin/producto_eliminar.php') ?>"
         data-csrf="<?= token_csrf() ?>">
        <div class="p-6 border-b border-pink-100 dark:border-uma-borde flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h2 class="font-display font-extrabold text-lg">Productos <span id="total-productos" class="chip bg-pink-50 text-uma-profundo dark:bg-uma-morado dark:text-pink-200">...</span></h2>
                <p class="text-xs texto-suave">Datos obtenidos con <code>fetch('api/productos.php?todos=1')</code></p>
            </div>
            <div class="flex flex-col sm:flex-row gap-2">
                <input type="text" id="filtro-texto" placeholder="Buscar por nombre..." class="campo sm:!w-56 !py-2">
                <select id="filtro-categoria" class="campo sm:!w-44 !py-2">
                    <option value="">Todas las categorías</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>"><?= e($cat['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
                <a href="<?= url('admin/producto_form.php') ?>" class="btn-primario !py-2"><i class="fa-solid fa-circle-plus"></i> Nuevo producto</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-pink-50/50 dark:bg-uma-noche/50 border-b border-pink-100 dark:border-uma-borde text-[11px] font-bold texto-suave uppercase">
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Producto</th>
                        <th class="py-3 px-4">Categoría</th>
                        <th class="py-3 px-4">Precio</th>
                        <th class="py-3 px-4">Stock</th>
                        <th class="py-3 px-4">Estado</th>
                        <th class="py-3 px-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-productos" class="divide-y divide-slate-100 dark:divide-uma-borde">
                    <tr><td colspan="7" class="py-8 text-center texto-suave">Cargando productos...</td></tr>
                </tbody>
            </table>
        </div>
        <p class="p-4 text-xs texto-suave border-t border-pink-100 dark:border-uma-borde">
            <i class="fa-solid fa-circle-info"></i> <strong>Eliminar:</strong> si el producto ya está en alguna orden, se desactiva para no perder el historial.
            <strong>Activar/Desactivar</strong> usa los métodos PUT y DELETE de la API.
        </p>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
