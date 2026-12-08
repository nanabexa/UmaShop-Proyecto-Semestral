<?php
// =====================================================================
// admin/menu.php: encabezado y pestañas comunes del panel admin.
// Abre la etiqueta <main>; cada página la cierra antes del footer.
// =====================================================================
if (!function_exists('requerir_admin')) { // si alguien lo abre directo
    http_response_code(403);
    exit;
}
$pagina_admin = basename($_SERVER['SCRIPT_NAME']);
$pestanas = [
    'index.php'     => ['Resumen', 'fa-chart-simple'],
    'productos.php' => ['Inventario de productos', 'fa-boxes-stacked'],
    'ordenes.php'   => ['Órdenes y códigos', 'fa-ticket'],
    'importar.php'  => ['Importar / Exportar', 'fa-file-import'],
];
?>
<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-gradient-to-r from-uma-morado via-[#5B3F8C] to-uma-profundo text-white rounded-3xl p-6 sm:p-8 mb-6 shadow-md flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-pink-100 text-xs font-mono mb-2">
                admin • rol verificado en el servidor
            </div>
            <h1 class="font-display font-black text-2xl sm:text-3xl">Panel de Administración UmaShop</h1>
            <p class="text-pink-100/90 text-xs sm:text-sm mt-1">Gestiona el catálogo y entrega las órdenes de los clientes.</p>
        </div>
        <a href="<?= url('index.php') ?>" class="px-4 py-2.5 rounded-xl bg-white text-uma-morado font-bold text-sm hover:bg-pink-50 self-start md:self-auto flex items-center gap-2">
            <i class="fa-solid fa-store"></i> Ver tienda
        </a>
    </div>

    <nav class="flex flex-wrap items-center gap-2 mb-6">
        <?php foreach ($pestanas as $archivo => [$texto, $icono]): ?>
            <a href="<?= url('admin/' . $archivo) ?>" class="<?= $pagina_admin === $archivo || ($archivo === 'productos.php' && $pagina_admin === 'producto_form.php') ? 'btn-primario' : 'btn-secundario border border-pink-200 dark:border-uma-borde' ?>">
                <i class="fa-solid <?= $icono ?>"></i> <?= e($texto) ?>
            </a>
        <?php endforeach; ?>
    </nav>
