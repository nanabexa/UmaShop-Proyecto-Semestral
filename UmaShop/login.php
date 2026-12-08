<?php
// =====================================================================
// login.php: inicio de sesión con "Recordarme" (RF-02)
// =====================================================================
require_once __DIR__ . '/includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */

if (esta_logueado()) {
    redirigir(url('index.php'));
}

$volver = ruta_segura($_POST['volver'] ?? ($_GET['volver'] ?? ''));
$correo = '';
$error = '';
$puede_recordar = cookies_opcionales_permitidas(); // RF-15

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();
    $correo = trim($_POST['correo'] ?? '');
    $clave = $_POST['clave'] ?? '';

    if ($correo === '' || $clave === '') {
        $error = 'Escribe tu correo y tu contraseña.';
    } else {
        $usuario = verificar_credenciales($pdo, $correo, $clave);
        if (!$usuario) {
            // Mensaje genérico: no decimos si falló el correo o la contraseña
            $error = 'Correo o contraseña incorrectos.';
        } else {
            iniciar_sesion_usuario($usuario);
            // "Recordarme" solo si lo marcó Y aceptó cookies (se valida en el servidor)
            if (!empty($_POST['recordar']) && $puede_recordar) {
                crear_cookie_recordar($pdo, $usuario['id']);
            }
            poner_mensaje('exito', 'Bienvenido/a, ' . explode(' ', $usuario['nombre'])[0] . '.');
            // El admin va a su panel, salvo que viniera de otra página
            if ($usuario['rol'] === 'admin' && $volver === url('index.php')) {
                $volver = url('admin/index.php');
            }
            redirigir($volver);
        }
    }
}

$titulo = 'Iniciar sesión';
require __DIR__ . '/includes/header.php';
?>
<main class="flex-1 flex items-center justify-center px-4 py-10">
    <div class="tarjeta max-w-md w-full p-6 sm:p-8">
        <div class="text-center mb-5">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-uma-profundo to-uma-lavanda text-white flex items-center justify-center mx-auto mb-3 shadow-md">
                <i class="fa-solid fa-horse-head text-lg"></i>
            </div>
            <h1 class="titulo text-2xl">Cuenta UmaShop</h1>
            <p class="text-xs texto-suave mt-1">Inicia sesión para finalizar tu compra y ver tus pases de retiro</p>
        </div>

        <div class="grid grid-cols-2 bg-pink-50 dark:bg-uma-noche p-1 rounded-xl mb-5">
            <span class="py-2 rounded-lg text-xs font-bold bg-white dark:bg-uma-tarjeta shadow-sm text-center">Iniciar Sesión</span>
            <a href="<?= url('registro.php') ?>?volver=<?= urlencode($volver) ?>" class="py-2 rounded-lg text-xs font-bold texto-suave hover:text-slate-800 text-center">Registrarse</a>
        </div>

        <?php if ($error): ?>
            <div class="mb-4 p-3 rounded-xl bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-200 text-sm font-semibold"><i class="fa-solid fa-circle-exclamation"></i> <?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" class="space-y-4" novalidate>
            <?= campo_csrf() ?>
            <input type="hidden" name="volver" value="<?= e($volver) ?>">
            <div>
                <label class="etiqueta" for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" value="<?= e($correo) ?>" required class="campo" autocomplete="email">
            </div>
            <div>
                <label class="etiqueta" for="clave">Contraseña</label>
                <input type="password" id="clave" name="clave" required class="campo" autocomplete="current-password">
            </div>
            <div>
                <label class="flex items-center gap-2 text-sm <?= $puede_recordar ? '' : 'opacity-60' ?>">
                    <input type="checkbox" name="recordar" value="1" class="accent-uma-rosa w-4 h-4" <?= $puede_recordar ? '' : 'disabled' ?>>
                    Recordarme por 30 días
                </label>
                <?php if (!$puede_recordar): ?>
                    <p class="text-xs texto-suave mt-1">
                        <i class="fa-solid fa-cookie-bite"></i> Acepta las cookies para usar esta opción.
                        <a href="<?= url('consentimiento.php') ?>" class="font-bold text-uma-profundo dark:text-uma-rosa hover:underline">Configurar</a>
                    </p>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn-primario w-full !py-3">Entrar a UmaShop</button>
        </form>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
