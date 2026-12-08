<?php
// =====================================================================
// funciones/usuarios.php: lógica y SQL de usuarios (RF-01, RF-02, RF-08)
// Todas las consultas usan sentencias preparadas (protección SQL).
// =====================================================================

// Contraseña válida: mínimo 8 caracteres, con letras y números.
function clave_valida($clave)
{
    return strlen($clave) >= 8 && preg_match('/[A-Za-z]/', $clave) && preg_match('/[0-9]/', $clave);
}

// Valida nombre y correo. Devuelve un arreglo de errores por campo.
function validar_datos_usuario($pdo, $nombre, $correo, $id_excluir = null)
{
    $errores = [];
    if ($nombre === '') {
        $errores['nombre'] = 'El nombre es obligatorio.';
    } elseif (mb_strlen($nombre) < 3 || mb_strlen($nombre) > 100) {
        $errores['nombre'] = 'El nombre debe tener entre 3 y 100 caracteres.';
    }

    if ($correo === '') {
        $errores['correo'] = 'El correo es obligatorio.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores['correo'] = 'El correo no tiene un formato válido.';
    } elseif (correo_existe($pdo, $correo, $id_excluir)) {
        $errores['correo'] = 'Ese correo ya está registrado.';
    }
    return $errores;
}

// ¿Ya existe otro usuario con ese correo? ($id_excluir sirve al editar el perfil)
function correo_existe($pdo, $correo, $id_excluir = null)
{
    $sql = 'SELECT COUNT(*) FROM usuarios WHERE correo = ? AND id <> ?';
    $consulta = $pdo->prepare($sql);
    $consulta->execute([$correo, (int) $id_excluir]);
    return $consulta->fetchColumn() > 0;
}

// Crea un cliente nuevo. La contraseña se guarda con password_hash (bcrypt).
function crear_usuario($pdo, $nombre, $correo, $clave)
{
    $consulta = $pdo->prepare('INSERT INTO usuarios (nombre, correo, contrasena, rol) VALUES (?, ?, ?, ?)');
    $consulta->execute([$nombre, $correo, password_hash($clave, PASSWORD_DEFAULT), 'cliente']);
    return (int) $pdo->lastInsertId();
}

function obtener_usuario($pdo, $id)
{
    $consulta = $pdo->prepare('SELECT id, nombre, correo, rol FROM usuarios WHERE id = ?');
    $consulta->execute([$id]);
    return $consulta->fetch() ?: null;
}

// Devuelve el usuario si el correo y la contraseña son correctos, o null.
function verificar_credenciales($pdo, $correo, $clave)
{
    $consulta = $pdo->prepare('SELECT id, nombre, correo, rol, contrasena FROM usuarios WHERE correo = ?');
    $consulta->execute([$correo]);
    $usuario = $consulta->fetch();
    // password_verify compara la contraseña escrita con el hash guardado
    if ($usuario && password_verify($clave, $usuario['contrasena'])) {
        unset($usuario['contrasena']); // nunca la llevamos a la sesión
        return $usuario;
    }
    return null;
}

// Actualiza nombre y correo; la contraseña solo si se envía una nueva.
function actualizar_perfil($pdo, $id, $nombre, $correo, $clave_nueva = '')
{
    if ($clave_nueva !== '') {
        $consulta = $pdo->prepare('UPDATE usuarios SET nombre = ?, correo = ?, contrasena = ? WHERE id = ?');
        $consulta->execute([$nombre, $correo, password_hash($clave_nueva, PASSWORD_DEFAULT), $id]);
    } else {
        $consulta = $pdo->prepare('UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?');
        $consulta->execute([$nombre, $correo, $id]);
    }
}

// ---------------------------------------------------------------------
// Token de "Recordarme" (se guarda el hash, no el token)
// ---------------------------------------------------------------------

function guardar_token_recordar($pdo, $id_usuario, $hash_token, $expira)
{
    $consulta = $pdo->prepare('UPDATE usuarios SET token_recordar = ?, token_expira = ? WHERE id = ?');
    $consulta->execute([$hash_token, $expira, $id_usuario]);
}

function buscar_usuario_por_token($pdo, $hash_token)
{
    $consulta = $pdo->prepare('SELECT id, nombre, correo, rol FROM usuarios WHERE token_recordar = ? AND token_expira > NOW()');
    $consulta->execute([$hash_token]);
    return $consulta->fetch() ?: null;
}

function borrar_token_recordar($pdo, $hash_token)
{
    $consulta = $pdo->prepare('UPDATE usuarios SET token_recordar = NULL, token_expira = NULL WHERE token_recordar = ?');
    $consulta->execute([$hash_token]);
}
