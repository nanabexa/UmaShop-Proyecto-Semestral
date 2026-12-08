<?php
// =====================================================================
// ARCHIVO DE CONFIGURACIÓN DE EJEMPLO
// 1. Copia este archivo y renómbralo a "config.php" (en esta misma carpeta).
// 2. Cambia los valores según tu instalación de XAMPP.
// config.php NO se entrega con credenciales personales.
// =====================================================================

// Datos de conexión a MySQL / MariaDB (valores por defecto de XAMPP)
define('DB_HOST', 'localhost');
define('DB_NOMBRE', 'umashop');
define('DB_USUARIO', 'root');
define('DB_CLAVE', '');

// Carpeta del proyecto dentro de htdocs. Se usa para armar los enlaces.
// Si copias el proyecto en htdocs/umashop, deja '/umashop'.
define('URL_BASE', '/umashop');

// Muestra errores detallados (true solo mientras desarrollas)
define('MODO_DESARROLLO', true);
