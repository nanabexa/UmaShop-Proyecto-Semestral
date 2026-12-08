<?php
// =====================================================================
// header.php: <head>, barra superior y menú principal.
// Antes de incluirlo, la página puede definir $titulo.
// =====================================================================
$titulo = $titulo ?? 'Tienda de Figuras, Peluches y Coleccionables';
$usuario_menu = usuario_actual();
$rol_menu = rol_actual();
$tema_menu = tema_actual();
$cantidad_carrito = cantidad_en_carrito();
$busqueda_header = $_GET['buscar'] ?? '';
?>
<!DOCTYPE html>
<html lang="es" class="<?= $tema_menu === 'oscuro' ? 'dark' : '' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UmaShop | <?= e($titulo) ?></title>
    <!-- Tailwind CSS por CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Fuentes: Outfit (títulos) y Plus Jakarta Sans (texto) -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Configuración global de Tailwind (colores "uma", fuentes y modo oscuro) -->
    <script src="<?= url('js/tailwind-config.js') ?>"></script>
    <!-- Hoja de estilos global del sitio (botones, tarjetas, campos, etc.) -->
    <link rel="stylesheet" href="<?= url('css/estilos.css') ?>">
</head>
<body class="min-h-screen flex flex-col antialiased bg-uma-crema dark:bg-uma-noche text-slate-800 dark:text-slate-100 selection:bg-uma-rosa selection:text-white">

    <!-- Contenedor de notificaciones toast (las crea js/app.js) -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-[60] flex flex-col gap-2 pointer-events-none"></div>

    <!-- BARRA SUPERIOR -->
    <div class="bg-gradient-to-r from-uma-profundo via-uma-rosa to-uma-lavanda text-white text-xs py-2 px-4">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-1.5">
            <div class="flex items-center gap-2">
                <span class="bg-white/20 px-2 py-0.5 rounded font-bold tracking-wide">UMASHOP</span>
                <span><i class="fa-solid fa-store"></i> Compra en línea y <strong>retira gratis en nuestro local</strong> (pago al retirar)</span>
                <a href="<?= url('sobre-nosotros.php') ?>" class="underline font-bold hidden md:inline">Sobre nosotros</a>
            </div>
            <div class="font-mono text-[11px] bg-uma-morado/40 px-3 py-0.5 rounded-full border border-white/25">
                Rol: <?= e($rol_menu) ?><?= $usuario_menu ? ' | Hola, ' . e(explode(' ', $usuario_menu['nombre'])[0]) : ' | Solo lectura y carrito' ?>
            </div>
        </div>
    </div>

    <!-- HEADER PRINCIPAL -->
    <header class="sticky top-0 z-30 bg-white/95 dark:bg-uma-tarjeta/95 backdrop-blur-md border-b border-pink-100 dark:border-uma-borde">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20 gap-3">

                <!-- Marca -->
                <a href="<?= url('index.php') ?>" class="flex items-center gap-2.5 shrink-0 group">
                    <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-gradient-to-tr from-uma-profundo to-uma-lavanda flex items-center justify-center text-white shadow-md shadow-uma-rosa/25 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-horse-head text-lg"></i>
                    </div>
                    <div>
                        <span class="font-display font-black text-xl sm:text-2xl tracking-tight text-slate-800 dark:text-white block leading-none">
                            Uma<span class="text-uma-rosa">Shop</span>
                        </span>
                        <span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase hidden sm:block">Figuras &amp; Peluches</span>
                    </div>
                </a>

                <!-- Buscador escritorio (envía al catálogo por GET) -->
                <form action="<?= url('index.php') ?>" method="get" class="hidden lg:flex flex-1 max-w-sm mx-2">
                    <div class="relative w-full">
                        <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="buscar" value="<?= e($busqueda_header) ?>" placeholder="Buscar figuras, peluches, llaveros..."
                               class="w-full pl-9 pr-3 py-2 bg-pink-50/60 dark:bg-uma-noche border border-pink-200/80 dark:border-uma-borde rounded-full text-sm focus:outline-none focus:bg-white dark:focus:bg-uma-noche focus:border-uma-rosa focus:ring-2 focus:ring-uma-rosa/20 transition-all">
                    </div>
                </form>

                <!-- Acciones según el rol -->
                <div class="flex items-center gap-1.5 sm:gap-2">
                    <!-- Botón de tema claro / oscuro -->
                    <form action="<?= url('tema.php') ?>" method="post">
                        <?= campo_csrf() ?>
                        <input type="hidden" name="tema" value="<?= $tema_menu === 'oscuro' ? 'claro' : 'oscuro' ?>">
                        <input type="hidden" name="volver" value="<?= e($_SERVER['REQUEST_URI']) ?>">
                        <button type="submit" class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-pink-50 dark:bg-uma-morado text-uma-morado dark:text-yellow-200 hover:bg-pink-100 dark:hover:bg-uma-borde flex items-center justify-center" title="Cambiar a modo <?= $tema_menu === 'oscuro' ? 'claro' : 'oscuro' ?>">
                            <i class="fa-solid <?= $tema_menu === 'oscuro' ? 'fa-sun' : 'fa-moon' ?>"></i>
                        </button>
                    </form>

                    <?php if ($rol_menu === 'admin'): ?>
                        <a href="<?= url('admin/index.php') ?>" class="btn-oscuro !px-3 !py-2 text-xs sm:text-sm">
                            <i class="fa-solid fa-sliders"></i><span class="hidden sm:inline">Panel Admin</span>
                        </a>
                    <?php elseif ($rol_menu === 'cliente'): ?>
                        <a href="<?= url('mis-ordenes.php') ?>" class="btn-secundario !px-3 !py-2 text-xs sm:text-sm">
                            <i class="fa-solid fa-receipt text-uma-rosa"></i><span class="hidden sm:inline">Mis Órdenes</span>
                        </a>
                    <?php endif; ?>

                    <?php if ($usuario_menu): ?>
                        <a href="<?= url('perfil.php') ?>" class="btn-secundario !px-3 !py-2 text-xs sm:text-sm" title="Mi perfil">
                            <i class="fa-solid fa-user"></i><span class="hidden md:inline">Perfil</span>
                        </a>
                        <form action="<?= url('logout.php') ?>" method="post">
                            <?= campo_csrf() ?>
                            <button type="submit" class="btn-peligro !px-3 !py-2 text-xs sm:text-sm" title="Cerrar sesión">
                                <i class="fa-solid fa-right-from-bracket"></i><span class="hidden md:inline">Salir</span>
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?= url('login.php') ?>" class="btn-primario !px-3 !py-2 text-xs sm:text-sm">
                            <i class="fa-solid fa-right-to-bracket"></i><span class="hidden sm:inline">Iniciar Sesión</span>
                        </a>
                    <?php endif; ?>

                    <!-- Carrito: abre el panel lateral -->
                    <button type="button" onclick="abrirCarrito(true)" class="btn-primario !px-3 !py-2 text-xs sm:text-sm">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span class="hidden sm:inline">Carrito</span>
                        <span class="bg-white text-uma-profundo text-xs font-black px-1.5 rounded-full"><?= $cantidad_carrito ?></span>
                    </button>
                </div>
            </div>

            <!-- Sub-barra: rol activo y buscador móvil -->
            <div class="py-2.5 border-t border-pink-100/80 dark:border-uma-borde flex flex-col md:flex-row md:items-center justify-between gap-2">
                <div class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-300">
                    <?php if ($rol_menu === 'admin'): ?>
                        <span class="px-2 py-0.5 rounded bg-sky-100 text-sky-700 dark:bg-sky-900/50 dark:text-sky-200 font-bold text-[11px]">ADMIN</span>
                        <span>Gestiona productos, inventario y entrega de órdenes.</span>
                    <?php elseif ($rol_menu === 'cliente'): ?>
                        <span class="px-2 py-0.5 rounded bg-pink-100 text-uma-profundo dark:bg-uma-morado dark:text-pink-200 font-bold text-[11px]">CLIENTE</span>
                        <span>Hola, <strong><?= e(explode(' ', $usuario_menu['nombre'])[0]) ?></strong>. Agrega productos y revisa tus pases de retiro.</span>
                    <?php else: ?>
                        <span class="px-2 py-0.5 rounded bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-200 font-bold text-[11px]">VISITANTE</span>
                        <span>Puedes ver el catálogo y llenar tu carrito. <a href="<?= url('registro.php') ?>" class="font-bold text-uma-profundo dark:text-uma-rosa hover:underline">Regístrate</a> para comprar.</span>
                    <?php endif; ?>
                </div>
                <form action="<?= url('index.php') ?>" method="get" class="lg:hidden w-full md:w-64">
                    <div class="relative w-full">
                        <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="buscar" value="<?= e($busqueda_header) ?>" placeholder="Buscar en UmaShop..."
                               class="w-full pl-8 pr-3 py-1.5 bg-pink-50/60 dark:bg-uma-noche border border-pink-200 dark:border-uma-borde rounded-full text-xs focus:outline-none focus:border-uma-rosa">
                    </div>
                </form>
            </div>
        </div>
    </header>
