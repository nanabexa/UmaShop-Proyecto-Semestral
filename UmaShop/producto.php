<?php
// =====================================================================
// producto.php?id=X: detalle de un producto (RF-04). 404 si no existe.
// =====================================================================
require_once __DIR__ . '/includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$producto = $id ? obtener_producto($pdo, $id) : null;
if (!$producto) {
    mostrar_error(404, 'El producto que buscas no existe o ya no está disponible.');
}

$en_carrito = obtener_carrito()[$producto['id']] ?? 0;
$titulo = $producto['nombre'];
require __DIR__ . '/includes/header.php';
?>
<main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <a href="<?= url('index.php') ?>#catalogo" class="text-sm font-bold text-uma-profundo dark:text-uma-rosa hover:underline"><i class="fa-solid fa-arrow-left"></i> Volver al catálogo</a>

    <div class="tarjeta overflow-hidden mt-4 grid grid-cols-1 md:grid-cols-2">
        <div class="bg-gradient-to-br from-pink-50 to-violet-50 dark:from-uma-morado/40 dark:to-uma-noche min-h-[300px] flex items-center justify-center">
            <img src="<?= e(url_imagen_producto($producto['imagen'])) ?>" alt="<?= e($producto['nombre']) ?>" class="w-full h-full max-h-[460px] object-cover" onerror="this.src='<?= url('imagenes/sin-imagen.png') ?>'">
        </div>
        <div class="p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-xs font-bold uppercase text-sky-700 dark:text-uma-celeste bg-sky-50 dark:bg-sky-950/40 px-2.5 py-1 rounded-lg"><?= e($producto['categoria']) ?></span>
                    <?php if ($producto['insignia']): ?>
                        <span class="text-xs font-bold text-uma-profundo bg-pink-50 dark:bg-uma-morado dark:text-pink-200 px-2.5 py-1 rounded-lg"><?= e($producto['insignia']) ?></span>
                    <?php endif; ?>
                </div>
                <h1 class="titulo text-2xl sm:text-3xl"><?= e($producto['nombre']) ?></h1>
                <p class="text-3xl font-extrabold text-uma-profundo dark:text-uma-rosa mt-2"><?= dinero($producto['precio']) ?></p>
                <p class="text-sm text-slate-600 dark:text-slate-300 mt-4 leading-relaxed"><?= nl2br(e($producto['descripcion'])) ?></p>
                <ul class="mt-5 space-y-1.5 text-xs texto-suave">
                    <li><i class="fa-solid fa-store text-uma-rosa w-4"></i> Retiro gratis en el local con tu código ENT.</li>
                    <li><i class="fa-solid fa-money-bill text-uma-rosa w-4"></i> Pagas al momento de retirar.</li>
                </ul>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100 dark:border-uma-borde space-y-3">
                <div class="text-sm">
                    <span class="texto-suave">Disponibilidad: </span>
                    <span class="font-bold <?= $producto['stock'] > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-500' ?>">
                        <?= $producto['stock'] > 0 ? (int) $producto['stock'] . ' en stock' : 'Agotado' ?>
                    </span>
                    <?php if ($en_carrito): ?><span class="texto-suave"> · Tienes <?= (int) $en_carrito ?> en el carrito</span><?php endif; ?>
                </div>
                <?php if ($producto['stock'] > 0): ?>
                    <form action="<?= url('carrito_accion.php') ?>" method="post" class="flex items-center gap-3">
                        <?= campo_csrf() ?>
                        <input type="hidden" name="accion" value="agregar">
                        <input type="hidden" name="id" value="<?= (int) $producto['id'] ?>">
                        <input type="hidden" name="volver" value="<?= e($_SERVER['REQUEST_URI']) ?>">
                        <label class="sr-only" for="cantidad">Cantidad</label>
                        <input type="number" id="cantidad" name="cantidad" value="1" min="1" max="<?= (int) $producto['stock'] ?>" class="campo !w-24 text-center font-bold">
                        <button type="submit" class="btn-primario flex-1 !py-3"><i class="fa-solid fa-cart-plus"></i> Agregar al Carrito</button>
                    </form>
                <?php else: ?>
                    <button class="btn-primario w-full !py-3" disabled>Producto agotado</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
