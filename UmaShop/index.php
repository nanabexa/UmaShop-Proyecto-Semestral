<?php
// =====================================================================
// index.php: catálogo público (RF-03)
// Búsqueda por texto, filtro por categoría y ordenamiento por GET.
// =====================================================================
require_once __DIR__ . '/includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */

// 1) Leer y limpiar los filtros de la URL
$buscar = trim($_GET['buscar'] ?? '');
$categoria = (int) ($_GET['categoria'] ?? 0);
$orden = $_GET['orden'] ?? 'destacados';
if (!array_key_exists($orden, ORDENES_PRODUCTOS)) {
    $orden = 'destacados';
}

// 2) Consultar la BD
$categorias = obtener_categorias($pdo);
$productos = buscar_productos($pdo, $buscar, $categoria, $orden);
$destacado = buscar_productos($pdo, '', 0, 'precio_desc')[0] ?? null;

// Iconos para las categorías (solo decoración)
$iconos = ['Figuras' => '🏆', 'Peluches' => '🧸', 'Llaveros' => '🔑', 'Pósters' => '🖼️', 'Accesorios' => '🎀'];

// Arma la URL del catálogo conservando los filtros actuales
function url_catalogo($cambios)
{
    $parametros = array_merge(['buscar' => $_GET['buscar'] ?? '', 'categoria' => $_GET['categoria'] ?? '', 'orden' => $_GET['orden'] ?? ''], $cambios);
    return url('index.php') . '?' . http_build_query(array_filter($parametros)) . '#catalogo';
}

// 3) Mostrar
$titulo = 'Catálogo';
require __DIR__ . '/includes/header.php';
?>
<main class="flex-1">
    <!-- Hero -->
    <section class="relative overflow-hidden bg-gradient-to-br from-pink-50 via-[#FFF0F7] to-violet-50 dark:from-uma-morado/50 dark:via-uma-noche dark:to-uma-noche border-b border-pink-100 dark:border-uma-borde">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-4 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/95 dark:bg-uma-tarjeta border border-uma-rosa/30 text-uma-profundo dark:text-uma-rosa text-xs font-bold">
                        <span class="w-2 h-2 rounded-full bg-uma-rosa animate-ping"></span>
                        <span>COLECCIÓN UMASHOP 2026 • RETIRO EN TIENDA</span>
                    </div>
                    <h1 class="titulo text-3xl sm:text-5xl leading-tight">
                        Figuras, peluches y llaveros
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-uma-profundo via-uma-rosa to-uma-lavanda">para tu colección</span>
                    </h1>
                    <p class="text-slate-600 dark:text-slate-300 text-sm sm:text-base max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        Explora el catálogo, arma tu carrito y confirma tu compra. Recibirás un <strong>código de retiro ENT</strong>
                        para recoger y pagar tus productos en nuestro local.
                    </p>
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3 pt-2">
                        <a href="#catalogo" class="btn-primario !px-6 !py-3 !rounded-2xl">Explorar Catálogo <i class="fa-solid fa-arrow-down text-xs"></i></a>
                        <?php if (!esta_logueado()): ?>
                            <a href="<?= url('login.php') ?>" class="btn-secundario !px-6 !py-3 !rounded-2xl bg-white dark:bg-uma-tarjeta border border-pink-200 dark:border-uma-borde">
                                <i class="fa-solid fa-right-to-bracket text-uma-rosa"></i> Iniciar Sesión / Registro
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($destacado): ?>
                    <div class="lg:col-span-5 flex justify-center">
                        <a href="<?= url('producto.php?id=' . $destacado['id']) ?>" class="relative w-64 h-72 sm:w-72 sm:h-80 bg-white/90 dark:bg-uma-tarjeta/90 rounded-[2.5rem] p-5 shadow-xl shadow-uma-rosa/10 border border-pink-100 dark:border-uma-borde flex flex-col items-center justify-center animate-float">
                            <span class="absolute -top-3 -right-2 bg-uma-rosa text-white text-xs font-black px-3 py-1 rounded-full shadow-md rotate-6">★ Destacado</span>
                            <img src="<?= e(url_imagen_producto($destacado['imagen'])) ?>" alt="<?= e($destacado['nombre']) ?>" class="w-44 h-44 object-cover rounded-3xl" onerror="this.src='<?= url('imagenes/sin-imagen.png') ?>'">
                            <p class="font-display font-extrabold text-base mt-3 text-center"><?= e($destacado['nombre']) ?></p>
                            <p class="text-xs texto-suave"><?= e($destacado['categoria']) ?> • <?= dinero($destacado['precio']) ?></p>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Filtros de categoría y orden -->
    <section id="catalogo" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-pink-100 dark:border-uma-borde pb-5">
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1 sm:pb-0">
                <a href="<?= url_catalogo(['categoria' => '']) ?>" class="px-4 py-2 rounded-full text-sm shrink-0 transition-all <?= $categoria === 0 ? 'font-bold bg-uma-morado text-white' : 'font-semibold bg-white dark:bg-uma-tarjeta text-slate-600 dark:text-slate-300 hover:bg-pink-50 border border-pink-200/80 dark:border-uma-borde' ?>">Todos</a>
                <?php foreach ($categorias as $cat): ?>
                    <a href="<?= url_catalogo(['categoria' => $cat['id']]) ?>" class="px-4 py-2 rounded-full text-sm shrink-0 transition-all <?= $categoria === (int) $cat['id'] ? 'font-bold bg-uma-morado text-white' : 'font-semibold bg-white dark:bg-uma-tarjeta text-slate-600 dark:text-slate-300 hover:bg-pink-50 border border-pink-200/80 dark:border-uma-borde' ?>">
                        <?= $iconos[$cat['nombre']] ?? '⭐' ?> <?= e($cat['nombre']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <form method="get" action="<?= url('index.php') ?>#catalogo" class="flex items-center justify-between sm:justify-end gap-3">
                <input type="hidden" name="buscar" value="<?= e($buscar) ?>">
                <input type="hidden" name="categoria" value="<?= $categoria ?: '' ?>">
                <span class="text-xs sm:text-sm texto-suave font-medium"><?= count($productos) ?> producto(s)</span>
                <select name="orden" onchange="this.form.submit()" class="campo !w-auto !py-2 font-semibold">
                    <option value="destacados" <?= $orden === 'destacados' ? 'selected' : '' ?>>Destacados</option>
                    <option value="precio_asc" <?= $orden === 'precio_asc' ? 'selected' : '' ?>>Precio: menor a mayor</option>
                    <option value="precio_desc" <?= $orden === 'precio_desc' ? 'selected' : '' ?>>Precio: mayor a menor</option>
                    <option value="nombre_asc" <?= $orden === 'nombre_asc' ? 'selected' : '' ?>>Nombre: A-Z</option>
                    <option value="nombre_desc" <?= $orden === 'nombre_desc' ? 'selected' : '' ?>>Nombre: Z-A</option>
                </select>
                <noscript><button class="btn-secundario !py-2">Ordenar</button></noscript>
            </form>
        </div>
        <?php if ($buscar !== ''): ?>
            <p class="mt-3 text-sm texto-suave">Resultados para "<strong><?= e($buscar) ?></strong>" · <a href="<?= url_catalogo(['buscar' => '']) ?>" class="text-uma-profundo font-bold hover:underline">Quitar búsqueda</a></p>
        <?php endif; ?>
    </section>

    <!-- Grid de productos -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 pb-16">
        <?php if (!$productos): ?>
            <div class="tarjeta text-center py-16">
                <div class="w-14 h-14 bg-pink-50 dark:bg-uma-morado rounded-full flex items-center justify-center mx-auto mb-3 text-uma-rosa">
                    <i class="fa-solid fa-magnifying-glass text-xl"></i>
                </div>
                <h3 class="titulo text-lg">Sin resultados</h3>
                <p class="text-sm texto-suave mt-1">No hay artículos que coincidan con tu búsqueda.</p>
                <a href="<?= url('index.php') ?>" class="btn-primario mt-4">Ver todo el catálogo</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($productos as $p): ?>
                    <?php require __DIR__ . '/includes/tarjeta_producto.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
