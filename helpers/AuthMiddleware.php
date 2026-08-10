<?php
/**
 * GlamStudio - Middleware de Autenticación
 * 
 * Controla el acceso a las rutas protegidas verificando
 * el JWT y el rol del usuario. Implementa la matriz de permisos
 * para Admin, Empleado y Cliente.
 */

class AuthMiddleware
{
    /**
     * Verifica que el usuario esté autenticado y tenga uno de los
     * roles permitidos. Si no cumple, redirige o muestra error.
     *
     * @param array $rolesPermitidos Lista de nombres de rol permitidos.
     *                                Ejemplo: ['Admin', 'Empleado']
     * @return object Payload del JWT si la validación es exitosa
     */
    public static function requireRole($rolesPermitidos = [])
    {
        $payload = JWTHelper::getPayload();

        // Si no hay token válido → redirigir al login
        if ($payload === null) {
            // Guardar la URL actual para redirigir después del login
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            
            Response::redirect('auth/login');
            exit;
        }

        // Si se especificaron roles permitidos, verificar que el usuario tenga uno
        if (!empty($rolesPermitidos)) {
            if (!in_array($payload->nombre_rol, $rolesPermitidos)) {
                // El usuario está autenticado pero no tiene el rol necesario
                http_response_code(403);
                $errorFile = VIEWS_PATH . 'errores/403.php';

                if (file_exists($errorFile)) {
                    require_once $errorFile;
                } else {
                    echo '<h1>Acceso Denegado</h1>';
                    echo '<p>No tienes permisos para acceder a esta sección.</p>';
                    echo '<a href="' . BASE_URL . '">Volver al inicio</a>';
                }
                exit;
            }
        }

        return $payload;
    }

    /**
     * Verifica solo que el usuario esté autenticado (cualquier rol).
     *
     * @return object Payload del JWT
     */
    public static function requireAuth()
    {
        return self::requireRole([]);
    }

    /**
     * Verifica que el usuario sea administrador.
     *
     * @return object Payload del JWT
     */
    public static function requireAdmin()
    {
        return self::requireRole(['Admin']);
    }

    /**
     * Verifica que el usuario sea cliente.
     *
     * @return object Payload del JWT
     */
    public static function requireCliente()
    {
        return self::requireRole(['Cliente']);
    }

    /**
     * Verifica que el usuario sea empleado (esteticista).
     *
     * @return object Payload del JWT
     */
    public static function requireEmpleado()
    {
        return self::requireRole(['Empleado']);
    }

    /**
     * Verifica que el usuario sea admin o empleado (staff del salón).
     *
     * @return object Payload del JWT
     */
    public static function requireStaff()
    {
        return self::requireRole(['Admin', 'Empleado']);
    }

    /**
     * Obtiene los datos del usuario autenticado actual sin bloquear.
     * Retorna null si no hay sesión activa (útil para la navbar).
     *
     * @return object|null Payload del JWT o null
     */
    public static function getCurrentUser()
    {
        return JWTHelper::getPayload();
    }

    /**
     * Verifica si el usuario actual tiene un rol específico.
     *
     * @param string $rol Nombre del rol a verificar
     * @return bool True si el usuario tiene el rol
     */
    public static function hasRole($rol)
    {
        $payload = JWTHelper::getPayload();
        
        if ($payload === null) {
            return false;
        }

        return $payload->nombre_rol === $rol;
    }

    /**
     * Verifica si hay un usuario autenticado.
     *
     * @return bool True si hay un JWT válido
     */
    public static function isLoggedIn()
    {
        return JWTHelper::isAuthenticated();
    }

    /**
     * Verifica que la petición venga con un token CSRF válido.
     * Protege contra ataques Cross-Site Request Forgery en formularios.
     *
     * @return bool True si el token CSRF es válido
     */
    public static function validateCSRF()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return true;
        }

        $tokenFromForm = $_POST['csrf_token'] ?? '';
        $tokenFromSession = $_SESSION['csrf_token'] ?? '';

        if (empty($tokenFromForm) || empty($tokenFromSession)) {
            return false;
        }

        return hash_equals($tokenFromSession, $tokenFromForm);
    }

    /**
     * Genera un token CSRF y lo almacena en la sesión.
     *
     * @return string Token CSRF generado
     */
    public static function generateCSRFToken()
    {
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
        return $token;
    }

    /**
     * Genera un campo hidden HTML con el token CSRF.
     * Para incluir en formularios.
     *
     * @return string HTML del input hidden con el token CSRF
     */
    public static function csrfField()
    {
        $token = self::generateCSRFToken();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
    }
}
