<?php
// =====================================================================
// Conexión a la base de datos con PDO.
// Se crea UNA sola conexión ($pdo) que usan todas las funciones.
// =====================================================================

// Si no existe config.php mostramos una ayuda en vez de un error raro.
if (!file_exists(__DIR__ . '/config.php')) {
    http_response_code(500);
    die('Falta el archivo config/config.php. Copia config/config.ejemplo.php como config.php y edita tus datos.');
}
require_once __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4',
        DB_USUARIO,
        DB_CLAVE,
        [
            // Lanza excepciones cuando hay errores SQL (más fácil de depurar)
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Los resultados llegan como arreglos asociativos: $fila['nombre']
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Consultas preparadas reales (protección contra inyección SQL)
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $error) {
    http_response_code(500);
    // En producción no mostramos el detalle del error (podría revelar datos)
    die(MODO_DESARROLLO ? 'Error de conexión: ' . $error->getMessage() : 'No se pudo conectar a la base de datos.');
}
