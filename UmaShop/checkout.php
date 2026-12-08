<?php
// =====================================================================
// checkout.php: finalizar compra (RF-06)
// GET  -> muestra el resumen para confirmar.
// POST -> crea la orden con transacción y redirige al pase de entrada.
// Solo usuarios con sesión: el visitante va al login y conserva su carrito.
// =====================================================================
require_once __DIR__ . '/includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */
requerir_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();
    // crear_orden vuelve a validar stock y precios con la BD dentro de la transacción
    $resultado = crear_orden($pdo, usuario_actual()['id'], obtener_carrito());

    if ($resultado['ok']) {
        vaciar_carrito();
        poner_mensaje('exito', '¡Compra registrada! Presenta tu código de retiro en el local.');
        redirigir(url('orden.php?id=' . $resultado['id']));
    }
    poner_mensaje('error', $resultado['error']);
    redirigir(url('carrito.php'));
}

$carrito = detalle_carrito($pdo);
if (!$carrito['items']) {
    poner_mensaje('aviso', 'Tu carrito está vacío.');
    redirigir(url('index.php'));
}

$titulo = 'Confirmar compra';
require __DIR__ . '/includes/header.php';
?>
<main class="flex-1 max-w-3xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="titulo text-2xl sm:text-3xl mb-6"><i class="fa-solid fa-ticket text-uma-rosa"></i> Confirmar compra</h1>
    <div class="tarjeta p-6 space-y-4">
        <p class="text-sm texto-suave">Revisa tu pedido. Al confirmar, se descontará el stock y recibirás un <strong>código de retiro ENT</strong>. El pago se realiza al retirar en el local.</p>
        <ul class="divide-y divide-pink-100 dark:divide-uma-borde">
            <?php foreach ($carrito['items'] as $item): ?>
                <li class="py-3 flex items-center justify-between gap-3 text-sm">
                    <span><strong><?= (int) $item['cantidad'] ?>x</strong> <?= e($item['nombre']) ?></span>
                    <span class="font-bold"><?= dinero($item['subtotal']) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="flex justify-between text-lg font-extrabold pt-3 border-t border-pink-100 dark:border-uma-borde">
            <span>Total a pagar al retirar</span>
            <span class="text-uma-profundo dark:text-uma-rosa"><?= dinero($carrito['total']) ?></span>
        </div>
        <div class="text-sm texto-suave">Cliente: <strong><?= e(usuario_actual()['nombre']) ?></strong> (<?= e(usuario_actual()['correo']) ?>)</div>
        <form method="post" class="flex flex-col sm:flex-row gap-3 justify-end">
            <?= campo_csrf() ?>
            <a href="<?= url('carrito.php') ?>" class="btn-secundario">Volver al carrito</a>
            <button type="submit" class="btn-primario !py-3"><i class="fa-solid fa-check"></i> Confirmar compra</button>
        </form>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
