<?php
// =====================================================================
// registro.php: registro de clientes (RF-01)
// Al registrarse, inicia sesión automáticamente.
// =====================================================================
require_once __DIR__ . '/includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */

if (esta_logueado()) {
    redirigir(url('index.php'));
}

$volver = ruta_segura($_POST['volver'] ?? ($_GET['volver'] ?? ''));
$nombre = '';
$correo = '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $clave = $_POST['clave'] ?? '';
    $clave2 = $_POST['clave2'] ?? '';

    // Validación en el servidor (aunque el navegador también valide)
    $errores = validar_datos_usuario($pdo, $nombre, $correo);
    if (!clave_valida($clave)) {
        $errores['clave'] = 'La contraseña debe tener mínimo 8 caracteres, con letras y números.';
    } elseif ($clave !== $clave2) {
        $errores['clave2'] = 'Las contraseñas no coinciden.';
    }

    if (!$errores) {
        $id = crear_usuario($pdo, $nombre, $correo, $clave);
        iniciar_sesion_usuario(obtener_usuario($pdo, $id));
        poner_mensaje('exito', '¡Cuenta creada! Bienvenido/a, ' . explode(' ', $nombre)[0] . '.');
        redirigir($volver);
    }
}

$titulo = 'Crear cuenta';
require __DIR__ . '/includes/header.php';
?>
<main class="flex-1 flex items-center justify-center px-4 py-10">
    <div class="tarjeta max-w-md w-full p-6 sm:p-8">
        <div class="text-center mb-5">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-uma-profundo to-uma-lavanda text-white flex items-center justify-center mx-auto mb-3 shadow-md">
                <i class="fa-solid fa-horse-head text-lg"></i>
            </div>
            <h1 class="titulo text-2xl">Crear cuenta</h1>
            <p class="text-xs texto-suave mt-1">Regístrate para comprar y recibir tu código de retiro</p>
        </div>

        <div class="grid grid-cols-2 bg-pink-50 dark:bg-uma-noche p-1 rounded-xl mb-5">
            <a href="<?= url('login.php') ?>?volver=<?= urlencode($volver) ?>" class="py-2 rounded-lg text-xs font-bold texto-suave hover:text-slate-800 text-center">Iniciar Sesión</a>
            <span class="py-2 rounded-lg text-xs font-bold bg-white dark:bg-uma-tarjeta shadow-sm text-center">Registrarse</span>
        </div>

        <form method="post" class="space-y-4" novalidate>
            <?= campo_csrf() ?>
            <input type="hidden" name="volver" value="<?= e($volver) ?>">
            <div>
                <label class="etiqueta" for="nombre">Nombre completo *</label>
                <input type="text" id="nombre" name="nombre" value="<?= e($nombre) ?>" required maxlength="100" placeholder="Ej. Sofía Mendoza" class="campo">
                <?php if (isset($errores['nombre'])): ?><p class="error-campo"><?= e($errores['nombre']) ?></p><?php endif; ?>
            </div>
            <div>
                <label class="etiqueta" for="correo">Correo electrónico *</label>
                <input type="email" id="correo" name="correo" value="<?= e($correo) ?>" required placeholder="tucorreo@ejemplo.com" class="campo">
                <?php if (isset($errores['correo'])): ?><p class="error-campo"><?= e($errores['correo']) ?></p><?php endif; ?>
            </div>
            <div>
                <label class="etiqueta" for="clave">Contraseña *</label>
                <input type="password" id="clave" name="clave" required minlength="8" placeholder="Mínimo 8 caracteres, letras y números" class="campo" autocomplete="new-password">
                <?php if (isset($errores['clave'])): ?><p class="error-campo"><?= e($errores['clave']) ?></p><?php endif; ?>
            </div>
            <div>
                <label class="etiqueta" for="clave2">Repetir contraseña *</label>
                <input type="password" id="clave2" name="clave2" required class="campo" autocomplete="new-password">
                <?php if (isset($errores['clave2'])): ?><p class="error-campo"><?= e($errores['clave2']) ?></p><?php endif; ?>
            </div>
            <button type="submit" class="btn-primario w-full !py-3">Crear cuenta y comprar</button>
        </form>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
