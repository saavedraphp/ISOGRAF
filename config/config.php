<?php
/**
 * Configuración de la base de datos SQL Server
 * Ajusta estos valores según tu configuración de Laragon
 */

// Configuración de la base de datos
define('DB_SERVER', 'localhost');
define('DB_NAME', 'demo_clientes');
define('DB_USERNAME', 'sa'); // Usuario por defecto de SQL Server
define('DB_PASSWORD', 'YourStrong@Passw0rd'); // Cambia esto con tu contraseña de SQL Server

// Configuración de la aplicación
define('APP_NAME', 'Sistema de Gestión de Clientes');
define('APP_TIMEZONE', 'America/Lima');

// Configuración de errores (cambiar a false en producción)
define('DEBUG_MODE', true);

// Establecer zona horaria
date_default_timezone_set(APP_TIMEZONE);

// Configuración de errores
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
