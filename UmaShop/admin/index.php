<?php
// =====================================================================
// admin/index.php: panel de administración (solo rol admin - RF-11)
// =====================================================================
require_once __DIR__ . '/../includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */
requerir_admin();

$estadisticas = estadisticas_admin($pdo);
$titulo = 'Panel de administración';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/menu.php';
?>
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <?php
        $tarjetas = [
            ['Productos activos', $estadisticas['productos'], 'fa-boxes-stacked', 'text-uma-rosa'],
            ['Órdenes pendientes', $estadisticas['pendientes'], 'fa-hourglass-half', 'text-amber-500'],
            ['Órdenes entregadas', $estadisticas['entregadas'], 'fa-check', 'text-emerald-500'],
            ['Productos agotados', $estadisticas['agotados'], 'fa-triangle-exclamation', 'text-rose-500'],
            ['Clientes', $estadisticas['clientes'], 'fa-users', 'text-uma-celeste'],
        ];
        foreach ($tarjetas as [$texto, $numero, $icono, $color]): ?>
            <div class="tarjeta p-5">
                <i class="fa-solid <?= $icono ?> <?= $color ?> text-lg"></i>
                <p class="titulo text-3xl mt-2"><?= (int) $numero ?></p>
                <p class="text-xs texto-suave font-semibold"><?= e($texto) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="<?= url('admin/productos.php') ?>" class="tarjeta p-6 hover:border-uma-rosa transition-colors">
            <i class="fa-solid fa-boxes-stacked text-2xl text-uma-rosa"></i>
            <h2 class="font-display font-extrabold text-lg mt-3">Inventario de productos</h2>
            <p class="text-sm texto-suave">Crear, editar, desactivar o eliminar productos.</p>
        </a>
        <a href="<?= url('admin/ordenes.php') ?>" class="tarjeta p-6 hover:border-uma-rosa transition-colors">
            <i class="fa-solid fa-ticket text-2xl text-uma-lavanda"></i>
            <h2 class="font-display font-extrabold text-lg mt-3">Órdenes y códigos ENT</h2>
            <p class="text-sm texto-suave">Buscar por código de retiro y marcar como entregado.</p>
        </a>
        <a href="<?= url('admin/importar.php') ?>" class="tarjeta p-6 hover:border-uma-rosa transition-colors">
            <i class="fa-solid fa-file-import text-2xl text-uma-celeste"></i>
            <h2 class="font-display font-extrabold text-lg mt-3">Importar / Exportar</h2>
            <p class="text-sm texto-suave">Catálogo en JSON mediante la API.</p>
        </a>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
