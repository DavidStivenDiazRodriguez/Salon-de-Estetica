<?php
/**
 * GlamStudio - Front Controller (Router Principal)
 * 
 * Punto de entrada único de la aplicación MVC.
 * Parsea la URL, determina el controlador y método a ejecutar,
 * y gestiona el enrutamiento de todas las peticiones.
 * 
 * Flujo: URL → Router → Controller → Model → View
 */

// ── Cargar configuración global ────────────────────────────
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/jwt.php';

// ── Cargar helpers ─────────────────────────────────────────
require_once __DIR__ . '/helpers/JWTHelper.php';
require_once __DIR__ . '/helpers/AuthMiddleware.php';
require_once __DIR__ . '/helpers/AuditLogger.php';
require_once __DIR__ . '/helpers/Validator.php';
require_once __DIR__ . '/helpers/Response.php';

// ── Iniciar sesión (para mensajes flash y datos temporales) ─
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Clase Router
 * 
 * Gestiona el enrutamiento de la aplicación:
 * - Parsea la URL en segmentos (controlador/método/parámetros)
 * - Carga el controlador correspondiente
 * - Ejecuta el método solicitado con los parámetros
 */
class Router
{
    // Controlador por defecto (homepage)
    private $controller = 'HomeController';
    // Método por defecto
    private $method = 'index';
    // Parámetros adicionales
    private $params = [];

    /**
     * Mapeo de rutas a controladores.
     * Cada clave es el primer segmento de la URL.
     */
    private $routes = [
        ''           => 'HomeController',
        'home'       => 'HomeController',
        'auth'       => 'AuthController',
        'usuario'    => 'UsuarioController',
        'servicio'   => 'ServicioController',
        'reserva'    => 'ReservaController',
        'admin'      => 'AdminController',
        'horario'    => 'HorarioController',
        'reporte'    => 'ReporteController',
        'api'        => 'ApiController',
    ];

    /**
     * Constructor: parsea la URL y ejecuta el enrutamiento.
     */
    public function __construct()
    {
        $url = $this->parseUrl();

        // ── Determinar controlador ──────────────────────────
        $controllerKey = !empty($url[0]) ? strtolower($url[0]) : '';

        if (array_key_exists($controllerKey, $this->routes)) {
            $this->controller = $this->routes[$controllerKey];
            unset($url[0]);
        } else {
            // Controlador no encontrado → Error 404
            $this->renderError(404);
            return;
        }

        // ── Cargar el archivo del controlador ───────────────
        $controllerFile = CONTROLLERS_PATH . $this->controller . '.php';

        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $this->controller = new $this->controller();
        } else {
            $this->renderError(404);
            return;
        }

        // ── Determinar método ───────────────────────────────
        if (isset($url[1]) && method_exists($this->controller, $url[1])) {
            $this->method = $url[1];
            unset($url[1]);
        }

        // ── Recoger parámetros restantes ────────────────────
        $this->params = $url ? array_values($url) : [];

        // ── Ejecutar el controlador/método con parámetros ───
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    /**
     * Parsea la URL del request.
     * Ejemplo: "auth/login" → ['auth', 'login']
     * 
     * @return array Segmentos de la URL
     */
    private function parseUrl()
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }

        return [];
    }

    /**
     * Renderiza una página de error (403, 404).
     * 
     * @param int $code Código HTTP del error
     */
    private function renderError($code)
    {
        http_response_code($code);
        $errorFile = VIEWS_PATH . "errores/{$code}.php";

        if (file_exists($errorFile)) {
            require_once $errorFile;
        } else {
            echo "<h1>Error {$code}</h1>";
            echo "<p>La página solicitada no fue encontrada.</p>";
            echo '<a href="' . BASE_URL . '">Volver al inicio</a>';
        }
    }
}

// ── Instanciar el router ───────────────────────────────────
$router = new Router();
