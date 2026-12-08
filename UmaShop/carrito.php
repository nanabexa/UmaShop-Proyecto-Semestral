<?php
// =====================================================================
// carrito.php: página completa del carrito (RF-05)
// Cualquiera puede usarlo; para finalizar la compra se pide sesión.
// =====================================================================
require_once __DIR__ . '/includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */

$carrito = detalle_carrito($pdo);
$titulo = 'Carrito';
require __DIR__ . '/includes/header.php';
?>
<main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="titulo text-2xl sm:text-3xl mb-6"><i class="fa-solid fa-bag-shopping text-uma-rosa"></i> Tu Carrito</h1>

    <?php if (!$carrito['items']): ?>
        <div class="tarjeta p-10 text-center">
            <p class="texto-suave">Tu carrito está vacío.</p>
            <a href="<?= url('index.php') ?>" class="btn-primario mt-4">Ir al catálogo</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 tarjeta divide-y divide-pink-100 dark:divide-uma-borde">
                <?php foreach ($carrito['items'] as $item): ?>
                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-4">
                        <img src="<?= e(url_imagen_producto($item['imagen'])) ?>" alt="<?= e($item['nombre']) ?>" class="w-20 h-20 rounded-2xl object-cover bg-pink-50" onerror="this.src='<?= url('imagenes/sin-imagen.png') ?>'">
                        <div class="flex-1 min-w-0">
                            <a href="<?= url('producto.php?id=' . (int) $item['id']) ?>" class="font-bold hover:text-uma-profundo"><?= e($item['nombre']) ?></a>
                            <p class="text-xs texto-suave"><?= dinero($item['precio']) ?> c/u · <?= (int) $item['stock'] ?> disponibles</p>
                        </div>
                        <!-- Cambiar cantidad (el servidor no deja pasar del stock) -->
                        <form action="<?= url('carrito_accion.php') ?>" method="post" class="flex items-center gap-2">
                            <?= campo_csrf() ?>
                            <input type="hidden" name="accion" value="cambiar">
                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                            <input type="hidden" name="volver" value="<?= url('carrito.php') ?>">
                            <input type="number" name="cantidad" value="<?= (int) $item['cantidad'] ?>" min="0" max="<?= (int) $item['stock'] ?>" class="campo !w-20 text-center font-bold" aria-label="Cantidad">
                            <button class="btn-secundario !px-3 !py-2" title="Actualizar cantidad"><i class="fa-solid fa-rotate"></i></button>
                        </form>
                        <span class="font-extrabold w-24 sm:text-right"><?= dinero($item['subtotal']) ?></span>
                        <form action="<?= url('carrito_accion.php') ?>" method="post">
                            <?= campo_csrf() ?>
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                            <input type="hidden" name="volver" value="<?= url('carrito.php') ?>">
                            <button class="btn-peligro !px-3 !py-2" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <aside class="tarjeta p-6 h-fit space-y-4">
                <h2 class="titulo text-lg">Resumen</h2>
                <div class="flex justify-between text-sm texto-suave"><span>Artículos</span><span><?= $carrito['cantidad'] ?></span></div>
                <div class="flex justify-between text-sm texto-suave"><span>Subtotal</span><span><?= dinero($carrito['total']) ?></span></div>
                <div class="flex justify-between text-sm texto-suave"><span>Retiro en local</span><span class="font-bold text-emerald-600">GRATIS</span></div>
                <div class="flex justify-between text-lg font-extrabold pt-3 border-t border-pink-100 dark:border-uma-borde">
                    <span>Total</span><span class="text-uma-profundo dark:text-uma-rosa"><?= dinero($carrito['total']) ?></span>
                </div>
                <a href="<?= url('checkout.php') ?>" class="btn-primario w-full !py-3"><i class="fa-solid fa-ticket"></i> Finalizar compra</a>
                <?php if (!esta_logueado()): ?>
                    <p class="text-xs texto-suave text-center">Te pediremos iniciar sesión. Tu carrito se conserva.</p>
                <?php endif; ?>
                <form action="<?= url('carrito_accion.php') ?>" method="post" onsubmit="return confirm('¿Vaciar el carrito?')">
                    <?= campo_csrf() ?>
                    <input type="hidden" name="accion" value="vaciar">
                    <input type="hidden" name="volver" value="<?= url('carrito.php') ?>">
                    <button class="btn-peligro w-full"><i class="fa-solid fa-trash-can"></i> Vaciar carrito</button>
                </form>
            </aside>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
