<?php
// =====================================================================
// sobre-nosotros.php: página informativa pública.
// Secciones en orden: 1) Quiénes somos  2) Misión y visión
// 3) Cómo comprar  4) Qué vendemos  5) Visítanos  6) Equipo
// =====================================================================
require_once __DIR__ . '/includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */

$categorias = contar_productos_por_categoria($pdo);

// Íconos de Font Awesome por categoría (sección 4)
$iconos = [
        'Figuras'    => 'fa-trophy',
        'Peluches'   => 'fa-paw',
        'Llaveros'   => 'fa-key',
        'Pósters'    => 'fa-image',
        'Accesorios' => 'fa-ribbon',
];

// Pasos del proceso de compra (sección 3)
$pasos = [
        ['fa-magnifying-glass', 'Explora', 'Busca y filtra figuras, peluches y más en el catálogo.'],
        ['fa-bag-shopping', 'Arma tu carrito', 'Agrega productos; nunca podrás pedir más de lo que hay en stock.'],
        ['fa-ticket', 'Confirma', 'Inicia sesión y confirma: recibes un código de retiro ENT-XXXXXX.'],
        ['fa-store', 'Retira y paga', 'Muestra tu pase en el local, paga y llévate tu pedido.'],
];

// Integrantes del equipo (sección 6)
// Formato: [nombre, rol, archivo de la foto]
// Las fotos se guardan en la carpeta indicada abajo.
$carpeta_fotos = 'imagenes/Integrantes/';
$equipo = [
        ['Viviana Nieto',     '8-1028-322', 'viviana.jpg'],
        ['Hannah Gittens',    '8-1023-2395', 'hannah.jpg'],
        ['Dayvelin Mendoza',  '8-1026-1204', 'dayvelin.jpg'],
        ['Juan Valeirao',     '8-1031-204', 'juan.jpg'],
        ['Joseph Alvarez',    '8-1031-657', 'joseph.jpg'],
];

$titulo = 'Sobre nosotros';
require __DIR__ . '/includes/header.php';
?>
    <main class="flex-1">

        <!-- 1. QUIÉNES SOMOS -->
        <section class="bg-gradient-to-br from-pink-50 via-[#FFF0F7] to-violet-50 dark:from-uma-morado/50 dark:via-uma-noche dark:to-uma-noche border-b border-pink-100 dark:border-uma-borde">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 text-center">
                <span class="chip bg-white dark:bg-uma-tarjeta text-uma-profundo dark:text-uma-rosa border border-uma-rosa/30">SOBRE NOSOTROS</span>
                <h1 class="titulo text-3xl sm:text-5xl mt-4">Somos <span class="text-transparent bg-clip-text bg-gradient-to-r from-uma-profundo via-uma-rosa to-uma-lavanda">UmaShop</span></h1>
                <p class="max-w-2xl mx-auto mt-4 text-slate-600 dark:text-slate-300 leading-relaxed">
                    Una tienda de figuras, peluches y coleccionables para fans de las carreras y el anime.
                    Compras en línea, reservamos tu pedido y lo retiras en nuestro local, sin costos de envío ni pagos en internet.
                </p>
            </div>
        </section>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">

            <!-- 2. MISIÓN Y VISIÓN -->
            <section>
                <h2 class="titulo text-2xl mb-4"><span class="text-uma-rosa">01.</span> Misión y visión</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="tarjeta p-6">
                        <i class="fa-solid fa-bullseye text-2xl text-uma-rosa"></i>
                        <h3 class="font-display font-extrabold text-lg mt-3">Misión</h3>
                        <p class="text-sm texto-suave mt-1">Que los coleccionistas consulten el stock real, aparten sus productos en minutos y los retiren con un código seguro, sin filas ni pagos en línea.</p>
                    </div>
                    <div class="tarjeta p-6">
                        <i class="fa-solid fa-eye text-2xl text-uma-lavanda"></i>
                        <h3 class="font-display font-extrabold text-lg mt-3">Visión</h3>
                        <p class="text-sm texto-suave mt-1">Ser la tienda de coleccionables de referencia de la comunidad, con un catálogo siempre actualizado y una atención rápida en el local.</p>
                    </div>
                </div>
            </section>

            <!-- 3. CÓMO COMPRAR -->
            <section>
                <h2 class="titulo text-2xl mb-4"><span class="text-uma-rosa">02.</span> ¿Cómo comprar?</h2>
                <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <?php foreach ($pasos as $numero => [$icono, $nombre, $texto]): ?>
                        <li class="tarjeta p-5">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-uma-rosa text-white font-display font-black flex items-center justify-center"><?= $numero + 1 ?></span>
                                <i class="fa-solid <?= $icono ?> text-uma-lavanda text-lg"></i>
                            </div>
                            <h3 class="font-display font-extrabold mt-3"><?= e($nombre) ?></h3>
                            <p class="text-xs texto-suave mt-1"><?= e($texto) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </section>

            <!-- 4. QUÉ VENDEMOS (datos reales de la BD) -->
            <section>
                <h2 class="titulo text-2xl mb-4"><span class="text-uma-rosa">03.</span> ¿Qué vendemos?</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                    <?php foreach ($categorias as $cat): ?>
                        <a href="<?= url('index.php?categoria=' . (int) $cat['id']) ?>#catalogo" class="tarjeta p-5 text-center hover:border-uma-rosa transition-colors">
                            <i class="fa-solid <?= $iconos[$cat['nombre']] ?? 'fa-star' ?> text-3xl text-uma-rosa"></i>
                            <h3 class="font-display font-extrabold mt-2"><?= e($cat['nombre']) ?></h3>
                            <p class="text-xs texto-suave"><?= (int) $cat['total'] ?> producto(s)</p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- 5. VISÍTANOS -->
            <section>
                <h2 class="titulo text-2xl mb-4"><span class="text-uma-rosa">04.</span> Visítanos</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="tarjeta p-6">
                        <i class="fa-solid fa-location-dot text-2xl text-uma-rosa"></i>
                        <h3 class="font-display font-extrabold mt-3">Dirección</h3>
                        <p class="text-sm texto-suave mt-1">Ciudad de Panamá, Panamá</p>
                    </div>
                    <div class="tarjeta p-6">
                        <i class="fa-solid fa-clock text-2xl text-uma-lavanda"></i>
                        <h3 class="font-display font-extrabold mt-3">Horario de retiro</h3>
                        <p class="text-sm texto-suave mt-1">Lunes a viernes: 10:00 a. m. – 7:00 p. m.<br>Sábados: 10:00 a. m. – 2:00 p. m.</p>
                    </div>
                    <div class="tarjeta p-6">
                        <i class="fa-solid fa-envelope text-2xl text-uma-celeste"></i>
                        <h3 class="font-display font-extrabold mt-3">Contacto</h3>
                        <p class="text-sm texto-suave mt-1">contacto@umashop.test</p>
                    </div>
                </div>
            </section>

            <!-- 6. EQUIPO -->
            <section>
                <h2 class="titulo text-2xl mb-1"><span class="text-uma-rosa">05.</span> Nuestro equipo</h2>
                <p class="text-sm texto-suave mb-4">Proyecto semestral de Ingeniería Web – Universidad Tecnológica de Panamá.</p>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                    <?php foreach ($equipo as [$nombre, $rol_equipo, $foto]):
                        $ruta_foto  = $carpeta_fotos . $foto;
                        $tiene_foto = $foto && is_file(__DIR__ . '/' . $ruta_foto);
                        ?>
                        <div class="tarjeta p-5 text-center">
                            <?php if ($tiene_foto): ?>
                                <img src="<?= url($ruta_foto) ?>"
                                     alt="Foto de <?= e($nombre) ?>"
                                     loading="lazy"
                                     class="w-24 h-24 mx-auto rounded-2xl object-cover border-2 border-uma-rosa/40">
                            <?php else: ?>
                                <!-- Respaldo: inicial del nombre si aún no hay foto -->
                                <div class="w-24 h-24 mx-auto rounded-2xl bg-gradient-to-tr from-uma-profundo to-uma-lavanda text-white flex items-center justify-center font-display font-black text-3xl">
                                    <?= e(mb_substr($nombre, 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <h3 class="font-bold text-sm mt-3"><?= e($nombre) ?></h3>
                            <p class="text-xs texto-suave"><?= e($rol_equipo) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <div class="text-center">
                <a href="<?= url('index.php') ?>#catalogo" class="btn-primario !px-6 !py-3">Ir al catálogo <i class="fa-solid fa-arrow-right text-xs"></i></a>
            </div>
        </div>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>