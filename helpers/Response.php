<?php
/**
 * GlamStudio - Helper de Respuestas
 * 
 * Centraliza la generación de respuestas HTTP:
 * - Respuestas JSON para la API REST
 * - Redirecciones con mensajes flash
 * - Renderizado de vistas con layout
 */

class Response
{
    /**
     * Envía una respuesta JSON al cliente.
     *
     * @param mixed $data    Datos a enviar
     * @param int   $status  Código HTTP (200, 400, 401, 404, 500)
     */
    public static function json($data, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Envía una respuesta JSON de éxito.
     *
     * @param string $message Mensaje de éxito
     * @param mixed  $data    Datos adicionales (opcional)
     * @param int    $status  Código HTTP
     */
    public static function success($message, $data = null, $status = 200)
    {
        $response = [
            'success' => true,
            'message' => $message,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        self::json($response, $status);
    }

    /**
     * Envía una respuesta JSON de error.
     *
     * @param string $message Mensaje de error
     * @param mixed  $errors  Errores de validación (opcional)
     * @param int    $status  Código HTTP
     */
    public static function error($message, $errors = null, $status = 400)
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        self::json($response, $status);
    }

    /**
     * Redirige a una URL de la aplicación.
     *
     * @param string $path Ruta relativa (sin BASE_URL). Ejemplo: 'auth/login'
     */
    public static function redirect($path)
    {
        header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
        exit;
    }

    /**
     * Redirige con un mensaje flash de éxito.
     *
     * @param string $path    Ruta de destino
     * @param string $message Mensaje a mostrar
     */
    public static function redirectWithSuccess($path, $message)
    {
        $_SESSION['flash_success'] = $message;
        self::redirect($path);
    }

    /**
     * Redirige con un mensaje flash de error.
     *
     * @param string $path    Ruta de destino
     * @param string $message Mensaje de error
     */
    public static function redirectWithError($path, $message)
    {
        $_SESSION['flash_error'] = $message;
        self::redirect($path);
    }

    /**
     * Redirige con errores de validación y datos del formulario.
     * Permite mostrar los errores y rellenar el formulario.
     *
     * @param string $path    Ruta de destino
     * @param array  $errors  Errores de validación
     * @param array  $oldData Datos del formulario para re-rellenar
     */
    public static function redirectWithErrors($path, $errors, $oldData = [])
    {
        $_SESSION['flash_errors'] = $errors;
        $_SESSION['old_data'] = $oldData;
        self::redirect($path);
    }

    /**
     * Renderiza una vista con el layout completo (header + contenido + footer).
     *
     * @param string $viewPath  Ruta de la vista relativa a views/. Ejemplo: 'home/index'
     * @param array  $data      Variables a pasar a la vista
     * @param bool   $useLayout Si true, incluye header y footer
     */
    public static function render($viewPath, $data = [], $useLayout = true)
    {
        // Extraer variables para que estén disponibles en la vista
        extract($data);

        // Obtener datos del usuario actual para la navbar
        $currentUser = AuthMiddleware::getCurrentUser();

        // Obtener mensajes flash
        $flashSuccess = self::getFlash('flash_success');
        $flashError = self::getFlash('flash_error');
        $flashErrors = self::getFlash('flash_errors');
        $oldData = self::getFlash('old_data');

        $viewFile = VIEWS_PATH . str_replace('/', DIRECTORY_SEPARATOR, $viewPath) . '.php';

        if (!file_exists($viewFile)) {
            http_response_code(404);
            echo "<h1>Error 404</h1><p>Vista no encontrada: {$viewPath}</p>";
            return;
        }

        if ($useLayout) {
            // Incluir header
            $headerFile = VIEWS_PATH . 'layouts' . DIRECTORY_SEPARATOR . 'header.php';
            if (file_exists($headerFile)) {
                require_once $headerFile;
            }
        }

        // Incluir la vista principal
        require $viewFile;

        if ($useLayout) {
            // Incluir footer
            $footerFile = VIEWS_PATH . 'layouts' . DIRECTORY_SEPARATOR . 'footer.php';
            if (file_exists($footerFile)) {
                require_once $footerFile;
            }
        }
    }

    /**
     * Renderiza una vista de dashboard con sidebar.
     *
     * @param string $viewPath  Ruta de la vista
     * @param array  $data      Variables a pasar a la vista
     */
    public static function renderDashboard($viewPath, $data = [])
    {
        // Extraer variables para que estén disponibles en la vista
        extract($data);

        // Obtener datos del usuario actual
        $currentUser = AuthMiddleware::getCurrentUser();

        // Obtener mensajes flash
        $flashSuccess = self::getFlash('flash_success');
        $flashError = self::getFlash('flash_error');
        $flashErrors = self::getFlash('flash_errors');
        $oldData = self::getFlash('old_data');

        $viewFile = VIEWS_PATH . str_replace('/', DIRECTORY_SEPARATOR, $viewPath) . '.php';

        if (!file_exists($viewFile)) {
            http_response_code(404);
            echo "<h1>Error 404</h1><p>Vista no encontrada: {$viewPath}</p>";
            return;
        }

        // Header
        $headerFile = VIEWS_PATH . 'layouts' . DIRECTORY_SEPARATOR . 'header.php';
        if (file_exists($headerFile)) {
            require_once $headerFile;
        }

        // Sidebar
        $sidebarFile = VIEWS_PATH . 'layouts' . DIRECTORY_SEPARATOR . 'sidebar.php';
        if (file_exists($sidebarFile)) {
            require_once $sidebarFile;
        }

        // Contenido principal (envuelto en contenedor del dashboard)
        echo '<main class="dashboard-content">';
        require $viewFile;
        echo '</main>';

        // Footer
        $footerFile = VIEWS_PATH . 'layouts' . DIRECTORY_SEPARATOR . 'footer.php';
        if (file_exists($footerFile)) {
            require_once $footerFile;
        }
    }

    /**
     * Obtiene y elimina un mensaje flash de la sesión.
     *
     * @param string $key Clave del mensaje flash
     * @return mixed|null Valor del flash o null
     */
    public static function getFlash($key)
    {
        if (isset($_SESSION[$key])) {
            $value = $_SESSION[$key];
            unset($_SESSION[$key]);
            return $value;
        }
        return null;
    }

    /**
     * Obtiene un valor old (del formulario anterior) para re-rellenar campos.
     *
     * @param string $field   Nombre del campo
     * @param mixed  $default Valor por defecto si no existe
     * @return mixed Valor del campo o default
     */
    public static function old($field, $default = '')
    {
        $oldData = $_SESSION['old_data'] ?? [];
        return $oldData[$field] ?? $default;
    }
}
