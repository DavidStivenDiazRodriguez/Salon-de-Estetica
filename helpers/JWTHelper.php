<?php
/**
 * GlamStudio - Helper JWT
 * 
 * Maneja la generación, validación y decodificación de
 * JSON Web Tokens usando la librería firebase/php-jwt.
 * 
 * Métodos principales:
 * - generateToken(): Crea un JWT con datos del usuario
 * - validateToken(): Verifica y decodifica un JWT
 * - getPayload(): Obtiene los datos del JWT de la cookie actual
 * - setTokenCookie(): Almacena el JWT en una cookie HttpOnly
 * - removeTokenCookie(): Elimina la cookie del JWT (logout)
 */

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\SignatureInvalidException;

class JWTHelper
{
    /**
     * Genera un token JWT con los datos del usuario.
     *
     * @param int    $idUsuario  ID del usuario
     * @param int    $idRol      ID del rol
     * @param string $nombreRol  Nombre del rol (Admin, Cliente, Empleado)
     * @param string $email      Email del usuario
     * @param string $nombre     Nombre del usuario
     * @return string Token JWT codificado
     */
    public static function generateToken($idUsuario, $idRol, $nombreRol, $email, $nombre)
    {
        $issuedAt = time();
        $expiration = $issuedAt + JWT_EXPIRATION;

        $payload = [
            'iss'         => JWT_ISSUER,             // Emisor
            'iat'         => $issuedAt,              // Fecha de emisión
            'exp'         => $expiration,            // Fecha de expiración
            'id_usuario'  => $idUsuario,             // ID del usuario
            'id_rol'      => $idRol,                 // ID del rol
            'nombre_rol'  => $nombreRol,             // Nombre del rol
            'email'       => $email,                 // Email del usuario
            'nombre'      => $nombre,                // Nombre del usuario
        ];

        return JWT::encode($payload, JWT_SECRET_KEY, JWT_ALGORITHM);
    }

    /**
     * Valida y decodifica un token JWT.
     *
     * @param string $token Token JWT a validar
     * @return object|null Payload decodificado o null si es inválido
     */
    public static function validateToken($token)
    {
        try {
            $decoded = JWT::decode($token, new Key(JWT_SECRET_KEY, JWT_ALGORITHM));
            return $decoded;
        } catch (ExpiredException $e) {
            // Token expirado
            error_log('JWT expirado: ' . $e->getMessage());
            return null;
        } catch (SignatureInvalidException $e) {
            // Firma inválida (token manipulado)
            error_log('JWT firma inválida: ' . $e->getMessage());
            return null;
        } catch (\Exception $e) {
            // Cualquier otro error de decodificación
            error_log('JWT error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtiene el payload del JWT almacenado en la cookie actual.
     *
     * @return object|null Payload decodificado o null si no hay token válido
     */
    public static function getPayload()
    {
        $token = self::getTokenFromCookie();

        if ($token === null) {
            return null;
        }

        return self::validateToken($token);
    }

    /**
     * Almacena el token JWT en una cookie HttpOnly segura.
     *
     * @param string $token Token JWT a almacenar
     */
    public static function setTokenCookie($token)
    {
        $cookieSettings = JWT_COOKIE_SETTINGS;

        setcookie(
            JWT_COOKIE_NAME,
            $token,
            [
                'expires'  => time() + JWT_EXPIRATION,
                'path'     => $cookieSettings['path'],
                'httponly'  => $cookieSettings['httponly'],
                'secure'   => $cookieSettings['secure'],
                'samesite' => $cookieSettings['samesite'],
            ]
        );
    }

    /**
     * Elimina la cookie del JWT (usado en logout).
     */
    public static function removeTokenCookie()
    {
        $cookieSettings = JWT_COOKIE_SETTINGS;

        setcookie(
            JWT_COOKIE_NAME,
            '',
            [
                'expires'  => time() - 3600, // Expirar en el pasado
                'path'     => $cookieSettings['path'],
                'httponly'  => $cookieSettings['httponly'],
                'secure'   => $cookieSettings['secure'],
                'samesite' => $cookieSettings['samesite'],
            ]
        );

        // También eliminar de la superglobal
        unset($_COOKIE[JWT_COOKIE_NAME]);
    }

    /**
     * Obtiene el token JWT de la cookie del request actual.
     *
     * @return string|null Token JWT o null si no existe
     */
    private static function getTokenFromCookie()
    {
        return isset($_COOKIE[JWT_COOKIE_NAME]) ? $_COOKIE[JWT_COOKIE_NAME] : null;
    }

    /**
     * Verifica si hay un usuario autenticado actualmente.
     *
     * @return bool True si hay un JWT válido en la cookie
     */
    public static function isAuthenticated()
    {
        return self::getPayload() !== null;
    }

    /**
     * Obtiene el ID del usuario autenticado actual.
     *
     * @return int|null ID del usuario o null si no está autenticado
     */
    public static function getCurrentUserId()
    {
        $payload = self::getPayload();
        return $payload ? $payload->id_usuario : null;
    }

    /**
     * Obtiene el rol del usuario autenticado actual.
     *
     * @return string|null Nombre del rol o null si no está autenticado
     */
    public static function getCurrentUserRole()
    {
        $payload = self::getPayload();
        return $payload ? $payload->nombre_rol : null;
    }
}
