<?php
/**
 * GlamStudio - Constantes Globales de la Aplicación
 * 
 * Centraliza la configuración general del sistema:
 * nombre del salón, URL base, timezone, y rutas del proyecto.
 */

// ── Información del Salón ──────────────────────────────────────
define('APP_NAME', 'GlamStudio');
define('APP_DESCRIPTION', 'Salón de Estética - Reserva y gestión de servicios de belleza');
define('APP_VERSION', '1.0.0');

// ── URL Base ───────────────────────────────────────────────────
// Ajustar según la configuración de XAMPP
define('BASE_URL', 'http://localhost/glamour-studio');

// ── Zona Horaria ───────────────────────────────────────────────
date_default_timezone_set('America/Bogota');
define('APP_TIMEZONE', 'America/Bogota');

// ── Rutas del Proyecto ─────────────────────────────────────────
define('ROOT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
define('CONFIG_PATH', ROOT_PATH . 'config' . DIRECTORY_SEPARATOR);
define('MODELS_PATH', ROOT_PATH . 'models' . DIRECTORY_SEPARATOR);
define('VIEWS_PATH', ROOT_PATH . 'views' . DIRECTORY_SEPARATOR);
define('CONTROLLERS_PATH', ROOT_PATH . 'controllers' . DIRECTORY_SEPARATOR);
define('HELPERS_PATH', ROOT_PATH . 'helpers' . DIRECTORY_SEPARATOR);
define('PUBLIC_PATH', ROOT_PATH . 'public' . DIRECTORY_SEPARATOR);

// ── Rutas de Assets ────────────────────────────────────────────
define('CSS_URL', BASE_URL . '/public/css');
define('JS_URL', BASE_URL . '/public/js');
define('IMG_URL', BASE_URL . '/public/img');

// ── Configuración de Sesión ────────────────────────────────────
define('SESSION_LIFETIME', 28800); // 8 horas en segundos (igual al JWT)

// ── Moneda ─────────────────────────────────────────────────────
define('APP_CURRENCY', 'COP');
define('APP_CURRENCY_SYMBOL', '$');

// ── Paginación por defecto ─────────────────────────────────────
define('DEFAULT_PAGE_SIZE', 10);

// ── Configuración de errores (desarrollo) ──────────────────────
// En producción, cambiar a 0 y loguear errores en archivo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ── Autoload de Composer (si existe) ───────────────────────────
$composerAutoload = ROOT_PATH . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
if (file_exists($composerAutoload)) {
    require_once $composerAutoload;
}
