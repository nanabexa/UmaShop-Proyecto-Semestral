<?php
// =====================================================================
// orden.php?id=X: pase de entrada / comprobante de retiro (RF-07)
// El cliente solo ve SUS órdenes (la de otro usuario da 404).
// El administrador puede ver cualquiera.
// =====================================================================
require_once __DIR__ . '/includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */
requerir_login();

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$o = $id ? obtener_orden($pdo, $id) : null;

// Respondemos 404 (y no 403) para no revelar que la orden existe.
if (!$o || (!es_admin() && (int) $o['id_usuario'] !== usuario_actual()['id'])) {
    mostrar_error(404, 'La orden que buscas no existe.');
}
$detalle = obtener_detalle_orden($pdo, $o['id']);

$titulo = 'Pase ' . $o['codigo_orden'];
require __DIR__ . '/includes/header.php';
?>
<main class="flex-1 max-w-xl w-full mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-4 no-print">
        <a href="<?= es_admin() ? url('admin/ordenes.php') : url('mis-ordenes.php') ?>" class="text-sm font-bold text-uma-profundo dark:text-uma-rosa hover:underline"><i class="fa-solid fa-arrow-left"></i> Volver</a>
        <button type="button" onclick="window.print()" class="btn-primario"><i class="fa-solid fa-print"></i> Imprimir / Guardar pase</button>
    </div>

    <!-- Pase imprimible (en css/estilos.css se oculta todo lo demás al imprimir) -->
    <div id="pase-imprimible" class="tarjeta p-5 sm:p-6">
        <div class="rounded-2xl border-2 border-dashed border-pink-200 dark:border-uma-borde bg-gradient-to-b from-pink-50/60 to-white dark:from-uma-morado/30 dark:to-uma-tarjeta p-5">
            <div class="flex items-start justify-between gap-3 border-b border-pink-100 dark:border-uma-borde pb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-xl bg-uma-rosa text-white flex items-center justify-center"><i class="fa-solid fa-horse-head"></i></div>
                    <div>
                        <h1 class="titulo text-lg leading-tight">UmaShop • Pase de Retiro</h1>
                        <p class="text-xs texto-suave font-mono"><?= e($o['codigo_orden']) ?> • <?= fecha_corta($o['fecha']) ?></p>
                    </div>
                </div>
                <?php require __DIR__ . '/includes/estado_orden.php'; ?>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-center py-4 border-b border-pink-100 dark:border-uma-borde">
                <div class="sm:col-span-5 flex flex-col items-center justify-center bg-white dark:bg-uma-noche p-3 rounded-2xl border border-pink-100 dark:border-uma-borde">
                    <!-- Dibujo decorativo generado por js/app.js a partir del código -->
                    <div class="w-28 h-28" data-qr="<?= e($o['codigo_retiro']) ?>"></div>
                    <span class="text-[10px] font-mono text-slate-400 mt-1">CÓDIGO VISUAL</span>
                </div>
                <div class="sm:col-span-7 space-y-2 text-sm">
                    <div>
                        <span class="text-[11px] font-bold uppercase text-slate-400 block">Código de retiro</span>
                        <span class="font-mono font-black text-xl text-uma-morado dark:text-pink-100 bg-pink-100/80 dark:bg-uma-morado px-3 py-1 rounded-xl inline-block mt-0.5 tracking-wider"><?= e($o['codigo_retiro']) ?></span>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase text-slate-400 block">Cliente</span>
                        <span class="font-bold"><?= e($o['cliente']) ?></span>
                    </div>
                    <div>
                        <span class="text-[11px] font-bold uppercase text-slate-400 block">Total a pagar al retirar</span>
                        <span class="font-display font-black text-base text-uma-profundo dark:text-uma-rosa"><?= dinero($o['total']) ?></span>
                    </div>
                    <?php if ($o['fecha_entrega']): ?>
                        <div>
                            <span class="text-[11px] font-bold uppercase text-slate-400 block">Entregado el</span>
                            <span class="font-bold"><?= fecha_corta($o['fecha_entrega']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="pt-3.5 space-y-3">
                <span class="text-[11px] font-bold uppercase text-slate-400 block">Detalle de lo comprado</span>
                <ul class="text-xs bg-pink-50/50 dark:bg-uma-noche/50 p-2.5 rounded-xl border border-pink-100 dark:border-uma-borde space-y-1">
                    <?php foreach ($detalle as $linea): ?>
                        <li class="flex justify-between gap-2">
                            <span><?= (int) $linea['cantidad'] ?>x <?= e($linea['nombre']) ?></span>
                            <span class="font-bold"><?= dinero($linea['precio_unitario'] * $linea['cantidad']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="w-full h-11 bg-white border border-slate-200 rounded-xl px-3 py-1.5" data-barras="<?= e($o['codigo_retiro']) ?>"></div>
                <p class="text-[11px] text-center texto-suave">Presenta este pase y una identificación en el local de UmaShop.</p>
            </div>
        </div>
    </div>

    <?php if (es_admin() && $o['estado'] === 'Pendiente'): ?>
        <form action="<?= url('admin/ordenes.php') ?>" method="post" class="mt-4 no-print">
            <?= campo_csrf() ?>
            <input type="hidden" name="id" value="<?= (int) $o['id'] ?>">
            <button class="btn-oscuro w-full"><i class="fa-solid fa-box-open"></i> Marcar como entregado</button>
        </form>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
