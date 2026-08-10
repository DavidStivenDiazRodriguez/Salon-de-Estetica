<?php
/**
 * GlamStudio - Controlador de Usuarios
 * 
 * Gestiona el CRUD de usuarios (administradores, empleados, clientes).
 * Solo accesible por administradores.
 */

class UsuarioController
{
    private $usuarioModel;
    private $rolModel;
    private $empleadoServicioModel;

    public function __construct()
    {
        AuthMiddleware::requireAdmin();
        
        require_once MODELS_PATH . 'UsuarioModel.php';
        require_once MODELS_PATH . 'RolModel.php';
        require_once MODELS_PATH . 'EmpleadoServicioModel.php';
        
        $this->usuarioModel = new UsuarioModel();
        $this->rolModel = new RolModel();
        $this->empleadoServicioModel = new EmpleadoServicioModel();
    }

    /**
     * Lista todos los usuarios.
     */
    public function index()
    {
        $estado = $_GET['estado'] ?? null;
        $usuarios = $this->usuarioModel->getAll($estado);
        $roles = $this->rolModel->getAll();

        Response::renderDashboard('admin/usuarios', [
            'usuarios' => $usuarios,
            'roles' => $roles,
            'filtroEstado' => $estado,
            'titulo' => 'Gestión de Usuarios'
        ]);
    }

    /**
     * Crea un nuevo usuario.
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect('usuario/index');
        }

        if (!AuthMiddleware::validateCSRF()) {
            Response::redirectWithError('usuario/index', 'Token de seguridad inválido.');
        }

        $val = new Validator($_POST);
        $val->required('nombre')->maxLength('nombre', 100)
            ->required('apellido')->maxLength('apellido', 100)
            ->required('email')->email('email')->maxLength('email', 150)
            ->required('id_rol')->numeric('id_rol')
            ->required('password')->password('password')
            ->required('estado')->inList('estado', ['Activo', 'Inactivo']);

        if ($val->fails()) {
            Response::redirectWithErrors('usuario/index', $val->getErrors(), $_POST);
        }

        $data = Validator::sanitizeAll($_POST);

        if ($this->usuarioModel->emailExists($data['email'])) {
            Response::redirectWithError('usuario/index', 'El correo electrónico ya está registrado.');
        }

        $idUsuario = $this->usuarioModel->create($data);

        if ($idUsuario) {
            $currentUser = AuthMiddleware::getCurrentUserId();
            AuditLogger::logCrud($currentUser, 'CREAR', 'usuarios', $idUsuario);

            // Si es empleado, se le pueden asignar servicios en la vista correspondiente
            Response::redirectWithSuccess('usuario/index', 'Usuario creado exitosamente.');
        } else {
            Response::redirectWithError('usuario/index', 'Error al crear el usuario.');
        }
    }

    /**
     * Actualiza un usuario existente.
     */
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect('usuario/index');
        }

        if (!AuthMiddleware::validateCSRF()) {
            Response::redirectWithError('usuario/index', 'Token de seguridad inválido.');
        }

        $idUsuario = $_POST['id_usuario'] ?? null;
        
        if (!$idUsuario) {
            Response::redirectWithError('usuario/index', 'ID de usuario no proporcionado.');
        }

        $val = new Validator($_POST);
        $val->required('nombre')->maxLength('nombre', 100)
            ->required('apellido')->maxLength('apellido', 100)
            ->required('email')->email('email')->maxLength('email', 150)
            ->required('id_rol')->numeric('id_rol')
            ->required('estado')->inList('estado', ['Activo', 'Inactivo']);

        if ($val->fails()) {
            Response::redirectWithErrors('usuario/index', $val->getErrors(), $_POST);
        }

        $data = Validator::sanitizeAll($_POST);

        if ($this->usuarioModel->emailExists($data['email'], $idUsuario)) {
            Response::redirectWithError('usuario/index', 'El correo electrónico ya está en uso por otro usuario.');
        }

        // Si se proporcionó contraseña, actualizarla
        if (!empty($_POST['password'])) {
            $valPassword = new Validator($_POST);
            $valPassword->password('password');
            
            if ($valPassword->fails()) {
                Response::redirectWithErrors('usuario/index', $valPassword->getErrors(), $_POST);
            }
            
            $this->usuarioModel->updatePassword($idUsuario, $_POST['password']);
        }

        $success = $this->usuarioModel->update($idUsuario, $data);

        if ($success) {
            $currentUser = AuthMiddleware::getCurrentUserId();
            AuditLogger::logCrud($currentUser, 'ACTUALIZAR', 'usuarios', $idUsuario);
            Response::redirectWithSuccess('usuario/index', 'Usuario actualizado exitosamente.');
        } else {
            Response::redirectWithError('usuario/index', 'Error al actualizar o no hubo cambios.');
        }
    }

    /**
     * Elimina un usuario (soft delete).
     */
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect('usuario/index');
        }

        if (!AuthMiddleware::validateCSRF()) {
            Response::redirectWithError('usuario/index', 'Token de seguridad inválido.');
        }

        $idUsuario = $_POST['id_usuario'] ?? null;
        
        if (!$idUsuario) {
            Response::redirectWithError('usuario/index', 'ID de usuario no proporcionado.');
        }

        // No permitir que el admin se elimine a sí mismo
        if ($idUsuario == AuthMiddleware::getCurrentUserId()) {
            Response::redirectWithError('usuario/index', 'No puedes eliminar tu propia cuenta.');
        }

        $success = $this->usuarioModel->delete($idUsuario);

        if ($success) {
            $currentUser = AuthMiddleware::getCurrentUserId();
            AuditLogger::logCrud($currentUser, 'ELIMINAR', 'usuarios', $idUsuario);
            Response::redirectWithSuccess('usuario/index', 'Usuario desactivado exitosamente.');
        } else {
            Response::redirectWithError('usuario/index', 'Error al desactivar el usuario.');
        }
    }

    /**
     * Asigna servicios a un empleado (esteticista).
     */
    public function asignarServicios()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect('usuario/index');
        }

        if (!AuthMiddleware::validateCSRF()) {
            Response::redirectWithError('usuario/index', 'Token de seguridad inválido.');
        }

        $idEmpleado = $_POST['id_empleado'] ?? null;
        $servicios = $_POST['servicios'] ?? []; // Array de IDs de servicios

        if (!$idEmpleado) {
            Response::redirectWithError('usuario/index', 'ID de empleado no proporcionado.');
        }

        // Primero eliminar todas las asignaciones actuales
        $this->empleadoServicioModel->unassignAllFromEmpleado($idEmpleado);

        // Luego insertar las nuevas
        $asignados = 0;
        foreach ($servicios as $idServicio) {
            if (is_numeric($idServicio)) {
                if ($this->empleadoServicioModel->assign($idEmpleado, $idServicio)) {
                    $asignados++;
                }
            }
        }

        $currentUser = AuthMiddleware::getCurrentUserId();
        AuditLogger::log($currentUser, 'ASIGNAR_SERVICIOS', 'empleados_servicios', $idEmpleado, ['total_asignados' => $asignados]);

        Response::redirectWithSuccess('usuario/index', "Se asignaron {$asignados} servicios al empleado.");
    }
}
