<?php
// =====================================================================
// footer.php: carrito lateral, banner de cookies, pie de página y scripts.
// =====================================================================
global $pdo; // por si se incluye dentro de una función (ej. mostrar_error)
$carrito_lateral = detalle_carrito($pdo);
$mensaje_flash = tomar_mensaje();
$pagina_actual = basename($_SERVER['SCRIPT_NAME']);
?>

    <!-- ==================== CARRITO LATERAL (drawer) ==================== -->
    <div id="carrito-fondo" onclick="abrirCarrito(false)" class="fixed inset-0 z-40 bg-uma-morado/45 backdrop-blur-sm hidden"></div>
    <aside id="carrito-panel" class="fixed top-0 right-0 z-50 h-full w-full max-w-md bg-white dark:bg-uma-tarjeta shadow-2xl flex flex-col transition-transform duration-300 drawer-closed" aria-label="Carrito">
        <div class="p-5 sm:p-6 border-b border-pink-100 dark:border-uma-borde flex items-center justify-between bg-pink-50/40 dark:bg-uma-noche/40">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-uma-rosa/15 text-uma-profundo flex items-center justify-center">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
                <div>
                    <h2 class="titulo text-lg leading-none">Tu Carrito</h2>
                    <span class="text-xs texto-suave"><?= $carrito_lateral['cantidad'] ?> artículo(s)</span>
                </div>
            </div>
            <button type="button" onclick="abrirCarrito(false)" class="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:bg-uma-borde" title="Cerrar">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="px-6 py-3 bg-gradient-to-r from-pink-50 to-violet-50 dark:from-uma-morado/40 dark:to-uma-noche border-b border-pink-100 dark:border-uma-borde">
            <p class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                <i class="fa-solid fa-store text-uma-rosa"></i> Retiro gratis en el local. Pagas al retirar con tu código ENT.
            </p>
        </div>

        <div class="flex-1 overflow-y-auto p-5 space-y-3">
            <?php if (!$carrito_lateral['items']): ?>
                <div class="text-center py-12 text-slate-400 text-sm">Tu carrito está vacío</div>
            <?php endif; ?>
            <?php foreach ($carrito_lateral['items'] as $item): ?>
                <div class="flex items-center gap-3 p-3 rounded-2xl bg-pink-50/40 dark:bg-uma-noche/50 border border-pink-100 dark:border-uma-borde">
                    <img src="<?= e(url_imagen_producto($item['imagen'])) ?>" alt="<?= e($item['nombre']) ?>" class="w-14 h-14 rounded-xl object-cover bg-white shrink-0" onerror="this.src='<?= url('imagenes/sin-imagen.png') ?>'">
                    <div class="flex-1 min-w-0">
                        <h4 class="font-bold text-xs sm:text-sm truncate"><?= e($item['nombre']) ?></h4>
                        <p class="text-xs text-uma-profundo dark:text-uma-rosa font-bold"><?= dinero($item['precio']) ?> · stock <?= (int) $item['stock'] ?></p>
                        <div class="flex items-center justify-between mt-1.5">
                            <div class="inline-flex items-center bg-white dark:bg-uma-tarjeta border border-pink-200 dark:border-uma-borde rounded-lg">
                                <form action="<?= url('carrito_accion.php') ?>" method="post">
                                    <?= campo_csrf() ?>
                                    <input type="hidden" name="accion" value="cambiar">
                                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                    <input type="hidden" name="cantidad" value="<?= $item['cantidad'] - 1 ?>">
                                    <input type="hidden" name="abrir" value="1">
                                    <input type="hidden" name="volver" value="<?= e($_SERVER['REQUEST_URI']) ?>">
                                    <button class="px-2 py-0.5 text-xs font-bold" title="Quitar uno">-</button>
                                </form>
                                <span class="px-2 text-xs font-bold"><?= (int) $item['cantidad'] ?></span>
                                <form action="<?= url('carrito_accion.php') ?>" method="post">
                                    <?= campo_csrf() ?>
                                    <input type="hidden" name="accion" value="cambiar">
                                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                    <input type="hidden" name="cantidad" value="<?= $item['cantidad'] + 1 ?>">
                                    <input type="hidden" name="abrir" value="1">
                                    <input type="hidden" name="volver" value="<?= e($_SERVER['REQUEST_URI']) ?>">
                                    <button class="px-2 py-0.5 text-xs font-bold disabled:opacity-30" title="Agregar uno" <?= $item['cantidad'] >= $item['stock'] ? 'disabled' : '' ?>>+</button>
                                </form>
                            </div>
                            <span class="font-extrabold text-sm"><?= dinero($item['subtotal']) ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="p-5 sm:p-6 border-t border-pink-100 dark:border-uma-borde bg-pink-50/30 dark:bg-uma-noche/40 space-y-3">
            <div class="flex justify-between text-base font-extrabold">
                <span>Total</span>
                <span class="text-uma-profundo dark:text-uma-rosa text-lg"><?= dinero($carrito_lateral['total']) ?></span>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <a href="<?= url('carrito.php') ?>" class="btn-secundario">Ver carrito</a>
                <a href="<?= url('checkout.php') ?>" class="btn-primario <?= $carrito_lateral['items'] ? '' : 'pointer-events-none opacity-50' ?>">
                    <i class="fa-solid fa-ticket"></i> Finalizar
                </a>
            </div>
        </div>
    </aside>

    <!-- ==================== FOOTER ==================== -->
    <footer class="bg-white dark:bg-uma-tarjeta border-t border-pink-100 dark:border-uma-borde mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs texto-suave">
            <div class="flex items-center gap-2">
                <span class="w-6 h-6 rounded-lg bg-uma-rosa text-white flex items-center justify-center"><i class="fa-solid fa-horse-head text-[11px]"></i></span>
                <span class="font-display font-bold text-slate-800 dark:text-white text-sm">UmaShop</span>
                <span>• Proyecto Semestral Ingeniería Web • UTP</span>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <a href="<?= url('index.php') ?>" class="hover:text-uma-profundo">Catálogo</a>
                <a href="<?= url('carrito.php') ?>" class="hover:text-uma-profundo">Carrito</a>
                <a href="<?= url('sobre-nosotros.php') ?>" class="hover:text-uma-profundo">Sobre nosotros</a>
                <a href="<?= url('consentimiento.php') ?>" class="font-bold hover:text-uma-profundo"><i class="fa-solid fa-cookie-bite"></i> Configuración de cookies</a>
            </div>
        </div>
    </footer>

    <!-- ==================== BANNER DE COOKIES (RF-15) ==================== -->
    <?php if (consentimiento_cookies() === null && $pagina_actual !== 'consentimiento.php'): ?>
        <div class="fixed bottom-0 inset-x-0 z-[55] p-3 sm:p-4">
            <div class="max-w-4xl mx-auto rounded-3xl bg-gradient-to-r from-uma-rosa via-pink-400 to-uma-lavanda p-[2px] shadow-2xl">
                <div class="rounded-[22px] bg-white dark:bg-uma-tarjeta p-4 sm:p-5 flex flex-col md:flex-row md:items-center gap-4">
                    <div class="flex items-start gap-3 flex-1">
                        <div class="w-10 h-10 rounded-2xl bg-pink-50 dark:bg-uma-morado text-uma-profundo flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-cookie-bite"></i>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                            Usamos una cookie <strong>necesaria</strong> para tu sesión y el carrito. Con tu permiso también guardamos
                            tu <strong>tema</strong> (claro/oscuro) y la opción <strong>Recordarme</strong> por 30 días.
                            <a href="<?= url('consentimiento.php') ?>" class="font-bold text-uma-profundo dark:text-uma-rosa hover:underline">Más información</a>
                        </p>
                    </div>
                    <form action="<?= url('consentimiento.php') ?>" method="post" class="flex gap-2 shrink-0">
                        <?= campo_csrf() ?>
                        <input type="hidden" name="volver" value="<?= e($_SERVER['REQUEST_URI']) ?>">
                        <button type="submit" name="decision" value="no" class="btn-secundario">Rechazar</button>
                        <button type="submit" name="decision" value="si" class="btn-primario">Aceptar</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Mensaje pendiente para mostrarlo como toast (lo lee js/app.js) -->
    <?php if ($mensaje_flash): ?>
        <div id="mensaje-flash" class="hidden" data-tipo="<?= e($mensaje_flash['tipo']) ?>" data-texto="<?= e($mensaje_flash['texto']) ?>"></div>
    <?php endif; ?>

    <script src="<?= url('js/app.js') ?>"></script>
    <?php foreach ($scripts_extra ?? [] as $script): // scripts propios de algunas páginas ?>
        <script src="<?= url($script) ?>"></script>
    <?php endforeach; ?>
    <?php if (!empty($_GET['carrito'])): ?>
        <script>abrirCarrito(true);</script>
    <?php endif; ?>
</body>
</html>
