<?php
// =====================================================================
// admin/ordenes.php: órdenes de clientes (RF-10)
// GET ?buscar=ENT-XXXXXX filtra; POST id marca la orden como "Entregado".
// =====================================================================
require_once __DIR__ . '/../includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */
requerir_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();
    $resultado = marcar_entregada($pdo, (int) ($_POST['id'] ?? 0));
    if ($resultado === 'ok') {
        poner_mensaje('exito', 'Orden marcada como entregada.');
    } elseif ($resultado === 'ya_entregada') {
        poner_mensaje('aviso', 'Atención: esta orden YA fue entregada anteriormente. No se volvió a entregar.');
    } else {
        poner_mensaje('error', 'La orden no existe.');
    }
    redirigir(url('admin/ordenes.php') . (isset($_POST['buscar']) ? '?buscar=' . urlencode($_POST['buscar']) : ''));
}

$buscar = trim($_GET['buscar'] ?? '');
$ordenes = listar_ordenes($pdo, $buscar);

$titulo = 'Órdenes';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/menu.php';
?>
    <div class="tarjeta overflow-hidden">
        <div class="p-6 border-b border-pink-100 dark:border-uma-borde flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-display font-extrabold text-lg">Órdenes y códigos de retiro <span class="chip bg-pink-50 text-uma-profundo dark:bg-uma-morado dark:text-pink-200"><?= count($ordenes) ?></span></h2>
                <p class="text-xs texto-suave">Busca el código ENT que presenta el cliente y marca la orden como entregada.</p>
            </div>
            <form method="get" class="flex gap-2 w-full sm:w-auto">
                <input type="text" name="buscar" value="<?= e($buscar) ?>" placeholder="ENT-XXXXXX, CMP o cliente" class="campo sm:!w-64 !py-2 font-mono">
                <button class="btn-primario !py-2" title="Buscar"><i class="fa-solid fa-magnifying-glass"></i></button>
                <?php if ($buscar !== ''): ?><a href="<?= url('admin/ordenes.php') ?>" class="btn-secundario !py-2" title="Limpiar"><i class="fa-solid fa-xmark"></i></a><?php endif; ?>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-pink-50/50 dark:bg-uma-noche/50 border-b border-pink-100 dark:border-uma-borde text-[11px] font-bold texto-suave uppercase">
                        <th class="py-3.5 px-4">Orden / Fecha</th>
                        <th class="py-3.5 px-4">Cliente</th>
                        <th class="py-3.5 px-4">Artículos</th>
                        <th class="py-3.5 px-4">Código retiro</th>
                        <th class="py-3.5 px-4">Total</th>
                        <th class="py-3.5 px-4">Estado</th>
                        <th class="py-3.5 px-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-uma-borde">
                    <?php if (!$ordenes): ?>
                        <tr><td colspan="7" class="py-8 text-center text-xs texto-suave">No se encontraron órdenes con ese filtro.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($ordenes as $o): ?>
                        <tr class="hover:bg-pink-50/30 dark:hover:bg-uma-noche/30">
                            <td class="py-3.5 px-4 font-mono font-bold text-xs"><?= e($o['codigo_orden']) ?><span class="block font-sans font-normal text-slate-400"><?= fecha_corta($o['fecha']) ?></span></td>
                            <td class="py-3.5 px-4 font-semibold"><?= e($o['cliente']) ?></td>
                            <td class="py-3.5 px-4 text-xs text-slate-600 dark:text-slate-300 max-w-xs"><?= e($o['resumen']) ?></td>
                            <td class="py-3.5 px-4"><span class="font-mono font-extrabold text-xs bg-pink-100 dark:bg-uma-morado text-uma-morado dark:text-pink-100 px-2.5 py-1 rounded-lg border border-pink-200 dark:border-uma-borde inline-block"><?= e($o['codigo_retiro']) ?></span></td>
                            <td class="py-3.5 px-4 font-bold text-uma-profundo dark:text-uma-rosa"><?= dinero($o['total']) ?></td>
                            <td class="py-3.5 px-4"><?php require __DIR__ . '/../includes/estado_orden.php'; ?></td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                                <a href="<?= url('orden.php?id=' . (int) $o['id']) ?>" class="btn-secundario !px-2.5 !py-1.5 text-xs"><i class="fa-solid fa-qrcode"></i> Pase</a>
                                <!-- El botón siempre se envía: si ya estaba entregada, el servidor muestra la advertencia -->
                                <form method="post" class="inline">
                                    <?= campo_csrf() ?>
                                    <input type="hidden" name="id" value="<?= (int) $o['id'] ?>">
                                    <input type="hidden" name="buscar" value="<?= e($buscar) ?>">
                                    <button class="<?= $o['estado'] === 'Entregado' ? 'btn-secundario opacity-60' : 'btn-oscuro' ?> !px-2.5 !py-1.5 text-xs" title="Marcar como entregado">
                                        <i class="fa-solid fa-box-open"></i> Entregar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
