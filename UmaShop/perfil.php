<?php
// =====================================================================
// perfil.php: actualizar nombre, correo y contraseña (RF-08)
// Para cambiar la contraseña se pide la contraseña actual.
// =====================================================================
require_once __DIR__ . '/includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */
requerir_login();

$id = usuario_actual()['id'];
$usuario = obtener_usuario($pdo, $id);
$nombre = $usuario['nombre'];
$correo = $usuario['correo'];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $clave_actual = $_POST['clave_actual'] ?? '';
    $clave_nueva = $_POST['clave_nueva'] ?? '';

    // El correo no puede repetirse con el de otro usuario (se excluye el propio id)
    $errores = validar_datos_usuario($pdo, $nombre, $correo, $id);

    if ($clave_nueva !== '') {
        if (!verificar_credenciales($pdo, $usuario['correo'], $clave_actual)) {
            $errores['clave_actual'] = 'La contraseña actual no es correcta.';
        }
        if (!clave_valida($clave_nueva)) {
            $errores['clave_nueva'] = 'La nueva contraseña debe tener mínimo 8 caracteres, con letras y números.';
        }
    }

    if (!$errores) {
        actualizar_perfil($pdo, $id, $nombre, $correo, $clave_nueva);
        // Actualizamos también los datos guardados en la sesión
        $_SESSION['usuario']['nombre'] = $nombre;
        $_SESSION['usuario']['correo'] = $correo;
        poner_mensaje('exito', 'Perfil actualizado correctamente.');
        redirigir(url('perfil.php'));
    }
}

$titulo = 'Mi perfil';
require __DIR__ . '/includes/header.php';
?>
<main class="flex-1 max-w-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="titulo text-2xl sm:text-3xl mb-6"><i class="fa-solid fa-user-pen text-uma-rosa"></i> Mi perfil</h1>
    <form method="post" class="tarjeta p-6 sm:p-8 space-y-4" novalidate>
        <?= campo_csrf() ?>
        <div>
            <label class="etiqueta" for="nombre">Nombre completo *</label>
            <input type="text" id="nombre" name="nombre" value="<?= e($nombre) ?>" required maxlength="100" class="campo">
            <?php if (isset($errores['nombre'])): ?><p class="error-campo"><?= e($errores['nombre']) ?></p><?php endif; ?>
        </div>
        <div>
            <label class="etiqueta" for="correo">Correo electrónico *</label>
            <input type="email" id="correo" name="correo" value="<?= e($correo) ?>" required class="campo">
            <?php if (isset($errores['correo'])): ?><p class="error-campo"><?= e($errores['correo']) ?></p><?php endif; ?>
        </div>

        <div class="pt-4 border-t border-pink-100 dark:border-uma-borde">
            <p class="text-sm font-bold mb-1">Cambiar contraseña</p>
            <p class="text-xs texto-suave mb-3">Déjalo en blanco si no quieres cambiarla.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="etiqueta" for="clave_actual">Contraseña actual</label>
                    <input type="password" id="clave_actual" name="clave_actual" class="campo" autocomplete="current-password">
                    <?php if (isset($errores['clave_actual'])): ?><p class="error-campo"><?= e($errores['clave_actual']) ?></p><?php endif; ?>
                </div>
                <div>
                    <label class="etiqueta" for="clave_nueva">Nueva contraseña</label>
                    <input type="password" id="clave_nueva" name="clave_nueva" minlength="8" class="campo" autocomplete="new-password">
                    <?php if (isset($errores['clave_nueva'])): ?><p class="error-campo"><?= e($errores['clave_nueva']) ?></p><?php endif; ?>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 justify-end pt-2">
            <a href="<?= url('mis-ordenes.php') ?>" class="btn-secundario">Mis órdenes</a>
            <button type="submit" class="btn-primario"><i class="fa-solid fa-floppy-disk"></i> Guardar cambios</button>
        </div>
    </form>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
