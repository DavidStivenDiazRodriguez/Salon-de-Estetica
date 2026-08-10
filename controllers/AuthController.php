<?php
/**
 * GlamStudio - Controlador de Autenticación
 * 
 * Gestiona el registro de clientes, login, logout y
 * verificación de credenciales.
 */

class AuthController
{
    private $usuarioModel;

    public function __construct()
    {
        // Cargar el modelo necesario
        require_once MODELS_PATH . 'UsuarioModel.php';
        $this->usuarioModel = new UsuarioModel();
    }

    /**
     * Muestra el formulario de login o procesa la solicitud POST.
     */
    public function login()
    {
        // Si ya está autenticado, redirigir según su rol
        if (AuthMiddleware::isLoggedIn()) {
            $this->redirectByRole(AuthMiddleware::getCurrentUserRole());
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleLoginPost();
        } else {
            // Mostrar formulario GET
            Response::render('auth/login');
        }
    }

    /**
     * Procesa la solicitud POST de login.
     */
    private function handleLoginPost()
    {
        // Validación CSRF
        if (!AuthMiddleware::validateCSRF()) {
            Response::redirectWithError('auth/login', 'Token de seguridad inválido. Inténtalo de nuevo.');
        }

        $val = new Validator($_POST);
        $val->required('email')->email('email')
            ->required('password', 'contraseña');

        if ($val->fails()) {
            Response::redirectWithErrors('auth/login', $val->getErrors(), $_POST);
        }

        $email = Validator::sanitize($_POST['email']);
        $password = $_POST['password'];

        $user = $this->usuarioModel->authenticate($email, $password);

        if ($user) {
            // Generar JWT
            $token = JWTHelper::generateToken(
                $user['id_usuario'],
                $user['id_rol'],
                $user['nombre_rol'],
                $user['email'],
                $user['nombre']
            );

            // Guardar en cookie
            JWTHelper::setTokenCookie($token);

            // Log de auditoría
            AuditLogger::logLogin($user['id_usuario'], $email);

            // ¿Hay una URL pendiente a la que intentaba acceder?
            if (!empty($_SESSION['redirect_after_login'])) {
                $redirectUrl = $_SESSION['redirect_after_login'];
                unset($_SESSION['redirect_after_login']);
                header("Location: $redirectUrl");
                exit;
            }

            // Redirigir según rol
            $this->redirectByRole($user['nombre_rol']);
        } else {
            // Log de intento fallido
            AuditLogger::logLoginFailed($email);
            Response::redirectWithError('auth/login', 'Credenciales incorrectas o cuenta inactiva.');
        }
    }

    /**
     * Muestra el formulario de registro o procesa la solicitud POST.
     * Solo para clientes.
     */
    public function registro()
    {
        // Si ya está autenticado, redirigir
        if (AuthMiddleware::isLoggedIn()) {
            $this->redirectByRole(AuthMiddleware::getCurrentUserRole());
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleRegistroPost();
        } else {
            Response::render('auth/registro');
        }
    }

    /**
     * Procesa la solicitud POST de registro de cliente.
     */
    private function handleRegistroPost()
    {
        // Validación CSRF
        if (!AuthMiddleware::validateCSRF()) {
            Response::redirectWithError('auth/registro', 'Token de seguridad inválido.');
        }

        $val = new Validator($_POST);
        $val->required('nombre')->minLength('nombre', 2)->maxLength('nombre', 100)
            ->required('apellido')->minLength('apellido', 2)->maxLength('apellido', 100)
            ->required('email')->email('email')->maxLength('email', 150)
            ->required('telefono')->phone('telefono')
            ->required('password')->password('password')
            ->required('password_confirm')->matches('password', 'password_confirm');

        if ($val->fails()) {
            Response::redirectWithErrors('auth/registro', $val->getErrors(), $_POST);
        }

        $data = Validator::sanitizeAll($_POST);

        // Verificar si el email ya existe
        if ($this->usuarioModel->emailExists($data['email'])) {
            Response::redirectWithError('auth/registro', 'El correo electrónico ya está registrado.');
        }

        // Asignar rol de Cliente (ID 2 según seed.sql)
        // En una implementación más robusta, se buscaría el ID por nombre_rol
        require_once MODELS_PATH . 'RolModel.php';
        $rolModel = new RolModel();
        $rolCliente = $rolModel->getByName('Cliente');

        if (!$rolCliente) {
            Response::redirectWithError('auth/registro', 'Error de configuración del sistema (Rol no encontrado).');
        }

        $data['id_rol'] = $rolCliente['id_rol'];
        $data['estado'] = 'Activo';

        // Crear usuario
        $idUsuario = $this->usuarioModel->create($data);

        if ($idUsuario) {
            // Log auditoría
            AuditLogger::log($idUsuario, 'REGISTRO_CLIENTE', 'usuarios', $idUsuario);

            Response::redirectWithSuccess('auth/login', 'Registro exitoso. Ahora puedes iniciar sesión.');
        } else {
            Response::redirectWithError('auth/registro', 'Ocurrió un error al crear tu cuenta. Inténtalo de nuevo.');
        }
    }

    /**
     * Cierra la sesión del usuario.
     */
    public function logout()
    {
        if (AuthMiddleware::isLoggedIn()) {
            AuditLogger::logLogout(JWTHelper::getCurrentUserId());
            JWTHelper::removeTokenCookie();
        }
        
        Response::redirect('home');
    }

    /**
     * Redirige al dashboard correspondiente según el rol.
     * @param string $rol
     */
    private function redirectByRole($rol)
    {
        switch ($rol) {
            case 'Admin':
                Response::redirect('admin/dashboard');
                break;
            case 'Empleado':
                // Por ahora el empleado comparte dashboard con el admin, pero con menos permisos
                Response::redirect('admin/dashboard');
                break;
            case 'Cliente':
                Response::redirect('cliente/dashboard');
                break;
            default:
                Response::redirect('home');
                break;
        }
    }
}
