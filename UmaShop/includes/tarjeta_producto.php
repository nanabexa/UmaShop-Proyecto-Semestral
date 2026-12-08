<?php
// =====================================================================
// tarjeta_producto.php: tarjeta de un producto del catálogo.
// Necesita la variable $p (fila de la tabla productos + categoria).
// =====================================================================
/** @var array $p  Producto (fila de productos + categoria) que define la página */
$url_detalle = url('producto.php?id=' . (int) $p['id']);
?>
<article class="tarjeta overflow-hidden flex flex-col card-product group">
    <a href="<?= $url_detalle ?>" class="relative h-52 bg-gradient-to-br from-pink-50 to-violet-50 dark:from-uma-morado/40 dark:to-uma-noche flex items-center justify-center overflow-hidden">
        <?php if ($p['stock'] <= 0): ?>
            <span class="absolute z-10 top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-uma-morado text-white">Agotado</span>
        <?php elseif ($p['insignia']): ?>
            <span class="absolute z-10 top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-extrabold <?= $p['insignia'] === 'Edición Limitada' ? 'bg-uma-lavanda text-uma-morado' : ($p['insignia'] === 'Nuevo' ? 'bg-uma-celeste text-uma-morado' : 'bg-uma-rosa text-white') ?>">
                <?= e($p['insignia']) ?>
            </span>
        <?php endif; ?>
        <img src="<?= e(url_imagen_producto($p['imagen'])) ?>" alt="<?= e($p['nombre']) ?>" loading="lazy"
             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
             onerror="this.src='<?= url('imagenes/sin-imagen.png') ?>'">
    </a>
    <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between text-xs mb-1">
                <span class="font-bold text-sky-600 dark:text-uma-celeste uppercase"><?= e($p['categoria']) ?></span>
                <span class="<?= $p['stock'] > 0 ? 'text-uma-profundo dark:text-uma-rosa' : 'text-rose-500' ?> font-semibold">Stock: <?= (int) $p['stock'] ?></span>
            </div>
            <h3 class="font-display font-extrabold text-base line-clamp-1">
                <a href="<?= $url_detalle ?>" class="hover:text-uma-profundo"><?= e($p['nombre']) ?></a>
            </h3>
            <p class="text-xs texto-suave mt-1 line-clamp-2"><?= e($p['descripcion']) ?></p>
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 dark:border-uma-borde flex items-center justify-between gap-2">
            <span class="font-display font-black text-xl"><?= dinero($p['precio']) ?></span>
            <div class="flex items-center gap-1.5">
                <a href="<?= $url_detalle ?>" class="p-2 rounded-xl bg-pink-50 hover:bg-pink-100 dark:bg-uma-morado text-uma-morado dark:text-pink-100" title="Ver detalles">
                    <i class="fa-solid fa-eye text-xs"></i>
                </a>
                <form action="<?= url('carrito_accion.php') ?>" method="post">
                    <?= campo_csrf() ?>
                    <input type="hidden" name="accion" value="agregar">
                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                    <input type="hidden" name="volver" value="<?= e($_SERVER['REQUEST_URI']) ?>">
                    <button type="submit" class="btn-primario !px-3.5 !py-2 text-xs" <?= $p['stock'] <= 0 ? 'disabled' : '' ?>>
                        <i class="fa-solid fa-plus"></i> Agregar
                    </button>
                </form>
            </div>
        </div>
    </div>
</article>
