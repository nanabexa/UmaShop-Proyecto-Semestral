<?php
// =====================================================================
// mis-ordenes.php: historial de compras del usuario (RF-07)
// Solo muestra las órdenes del usuario conectado.
// =====================================================================
require_once __DIR__ . '/includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */
requerir_login();

$usuario = usuario_actual();
$ordenes = obtener_ordenes_usuario($pdo, $usuario['id']);

$titulo = 'Mis órdenes';
require __DIR__ . '/includes/header.php';
?>
<main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="tarjeta p-6 sm:p-8 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-uma-profundo to-uma-lavanda text-white flex items-center justify-center font-display font-black text-2xl shadow-md">
                <?= e(mb_strtoupper(mb_substr($usuario['nombre'], 0, 1))) ?>
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <h1 class="titulo text-xl sm:text-2xl"><?= e($usuario['nombre']) ?></h1>
                    <span class="chip bg-pink-50 text-uma-profundo border border-pink-200 dark:bg-uma-morado dark:text-pink-200 dark:border-uma-borde"><?= $usuario['rol'] === 'admin' ? 'Administrador' : 'Cliente registrado' ?></span>
                </div>
                <p class="text-xs sm:text-sm texto-suave"><?= e($usuario['correo']) ?></p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= url('index.php') ?>" class="btn-secundario">Volver a la tienda</a>
            <a href="<?= url('perfil.php') ?>" class="btn-secundario"><i class="fa-solid fa-user-pen"></i> Editar perfil</a>
        </div>
    </div>

    <div class="tarjeta overflow-hidden">
        <div class="p-6 border-b border-pink-100 dark:border-uma-borde flex items-center justify-between">
            <div>
                <h2 class="font-display font-extrabold text-lg">Historial de compras y códigos de retiro</h2>
                <p class="text-xs texto-suave">Presenta el código ENT en el local para retirar y pagar.</p>
            </div>
            <span class="chip bg-pink-50 text-uma-profundo dark:bg-uma-morado dark:text-pink-200"><?= count($ordenes) ?> compra(s)</span>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-uma-borde">
            <?php if (!$ordenes): ?>
                <div class="p-8 text-center text-sm texto-suave">
                    Aún no tienes compras registradas.
                    <a href="<?= url('index.php') ?>" class="font-bold text-uma-profundo hover:underline">Ir al catálogo</a>
                </div>
            <?php endif; ?>
            <?php foreach ($ordenes as $o): ?>
                <div class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-mono font-bold text-sm"><?= e($o['codigo_orden']) ?></span>
                            <span class="text-xs text-slate-400"><?= fecha_corta($o['fecha']) ?></span>
                            <span class="font-mono font-extrabold text-xs bg-pink-100/80 dark:bg-uma-morado text-uma-morado dark:text-pink-100 px-2.5 py-0.5 rounded-lg border border-pink-200 dark:border-uma-borde">Código: <?= e($o['codigo_retiro']) ?></span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300"><?= e($o['resumen']) ?></p>
                    </div>
                    <div class="flex items-center justify-between md:justify-end gap-3 shrink-0">
                        <span class="font-extrabold"><?= dinero($o['total']) ?></span>
                        <?php require __DIR__ . '/includes/estado_orden.php'; ?>
                        <a href="<?= url('orden.php?id=' . (int) $o['id']) ?>" class="btn-primario !px-3 !py-1.5 text-xs"><i class="fa-solid fa-qrcode"></i> Ver pase</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
