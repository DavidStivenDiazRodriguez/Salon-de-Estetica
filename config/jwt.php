<?php
/**
 * GlamStudio - Configuración JWT
 * 
 * Define las constantes necesarias para la generación y validación
 * de JSON Web Tokens (JWT) usados en la autenticación.
 */

// Clave secreta para firmar los tokens JWT
// En producción, usar una clave más larga generada con: bin2hex(random_bytes(32))
define('JWT_SECRET_KEY', 'glamstudio_jwt_secret_key_2026_s3cur3!@#');

// Algoritmo de firma
define('JWT_ALGORITHM', 'HS256');

// Tiempo de expiración del token en segundos (8 horas = 28800 segundos)
define('JWT_EXPIRATION', 28800);

// Nombre de la cookie donde se almacena el token
define('JWT_COOKIE_NAME', 'glamstudio_token');

// Issuer del token (identificador de la aplicación)
define('JWT_ISSUER', 'glamstudio-app');

// Configuración de la cookie JWT
define('JWT_COOKIE_SETTINGS', [
    'httponly' => true,        // No accesible desde JavaScript (protección XSS)
    'secure'  => false,        // false para desarrollo local (HTTP). En producción: true (HTTPS)
    'samesite' => 'Strict',    // Protección CSRF
    'path'    => '/',          // Disponible en toda la aplicación
]);
