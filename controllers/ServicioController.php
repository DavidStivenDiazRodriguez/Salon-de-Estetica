<?php
/**
 * GlamStudio - Controlador de Servicios
 * 
 * Gestiona el CRUD de servicios y categorías.
 * Solo accesible por administradores.
 */

class ServicioController
{
    private $servicioModel;
    private $categoriaModel;

    public function __construct()
    {
        AuthMiddleware::requireAdmin();
        
        require_once MODELS_PATH . 'ServicioModel.php';
        require_once MODELS_PATH . 'CategoriaServicioModel.php';
        
        $this->servicioModel = new ServicioModel();
        $this->categoriaModel = new CategoriaServicioModel();
    }

    /**
     * Lista todos los servicios.
     */
    public function index()
    {
        $estado = $_GET['estado'] ?? null;
        $servicios = $this->servicioModel->getAll($estado);
        $categorias = $this->categoriaModel->getAll();

        Response::renderDashboard('admin/servicios', [
            'servicios' => $servicios,
            'categorias' => $categorias,
            'filtroEstado' => $estado,
            'titulo' => 'Gestión de Servicios'
        ]);
    }

    /**
     * Crea un nuevo servicio.
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect('servicio/index');
        }

        if (!AuthMiddleware::validateCSRF()) {
            Response::redirectWithError('servicio/index', 'Token de seguridad inválido.');
        }

        $val = new Validator($_POST);
        $val->required('nombre_servicio')->maxLength('nombre_servicio', 100)
            ->required('id_categoria')->numeric('id_categoria')
            ->required('precio')->numeric('precio')
            ->required('duracion_minutos')->numeric('duracion_minutos')
            ->required('estado')->inList('estado', ['Activo', 'Inactivo']);

        if ($val->fails()) {
            Response::redirectWithErrors('servicio/index', $val->getErrors(), $_POST);
        }

        $data = Validator::sanitizeAll($_POST);

        // Procesar imagen si se subió
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $data['imagen_url'] = $this->uploadImage($_FILES['imagen']);
            if (!$data['imagen_url']) {
                Response::redirectWithError('servicio/index', 'Error al subir la imagen. Formato o tamaño inválido.');
            }
        }

        $idServicio = $this->servicioModel->create($data);

        if ($idServicio) {
            $currentUser = AuthMiddleware::getCurrentUserId();
            AuditLogger::logCrud($currentUser, 'CREAR', 'servicios', $idServicio);
            Response::redirectWithSuccess('servicio/index', 'Servicio creado exitosamente.');
        } else {
            Response::redirectWithError('servicio/index', 'Error al crear el servicio.');
        }
    }

    /**
     * Actualiza un servicio existente.
     */
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect('servicio/index');
        }

        if (!AuthMiddleware::validateCSRF()) {
            Response::redirectWithError('servicio/index', 'Token de seguridad inválido.');
        }

        $idServicio = $_POST['id_servicio'] ?? null;
        
        if (!$idServicio) {
            Response::redirectWithError('servicio/index', 'ID de servicio no proporcionado.');
        }

        $val = new Validator($_POST);
        $val->required('nombre_servicio')->maxLength('nombre_servicio', 100)
            ->required('id_categoria')->numeric('id_categoria')
            ->required('precio')->numeric('precio')
            ->required('duracion_minutos')->numeric('duracion_minutos')
            ->required('estado')->inList('estado', ['Activo', 'Inactivo']);

        if ($val->fails()) {
            Response::redirectWithErrors('servicio/index', $val->getErrors(), $_POST);
        }

        $data = Validator::sanitizeAll($_POST);

        // Procesar nueva imagen si se subió
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $data['imagen_url'] = $this->uploadImage($_FILES['imagen']);
            if (!$data['imagen_url']) {
                Response::redirectWithError('servicio/index', 'Error al subir la imagen. Formato o tamaño inválido.');
            }
        }

        $success = $this->servicioModel->update($idServicio, $data);

        if ($success) {
            $currentUser = AuthMiddleware::getCurrentUserId();
            AuditLogger::logCrud($currentUser, 'ACTUALIZAR', 'servicios', $idServicio);
            Response::redirectWithSuccess('servicio/index', 'Servicio actualizado exitosamente.');
        } else {
            Response::redirectWithError('servicio/index', 'Error al actualizar o no hubo cambios.');
        }
    }

    /**
     * Elimina un servicio (soft delete).
     */
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect('servicio/index');
        }

        if (!AuthMiddleware::validateCSRF()) {
            Response::redirectWithError('servicio/index', 'Token de seguridad inválido.');
        }

        $idServicio = $_POST['id_servicio'] ?? null;
        
        if (!$idServicio) {
            Response::redirectWithError('servicio/index', 'ID de servicio no proporcionado.');
        }

        $success = $this->servicioModel->delete($idServicio);

        if ($success) {
            $currentUser = AuthMiddleware::getCurrentUserId();
            AuditLogger::logCrud($currentUser, 'ELIMINAR', 'servicios', $idServicio);
            Response::redirectWithSuccess('servicio/index', 'Servicio desactivado exitosamente.');
        } else {
            Response::redirectWithError('servicio/index', 'Error al desactivar el servicio.');
        }
    }

    /**
     * Sube una imagen de servicio al servidor.
     * @param array $file Arreglo $_FILES['campo']
     * @return string|false Nombre de archivo o false en error
     */
    private function uploadImage($file)
    {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $maxSize = 2 * 1024 * 1024; // 2MB

        if (!in_array($file['type'], $allowedTypes) || $file['size'] > $maxSize) {
            return false;
        }

        // Crear directorio si no existe
        $uploadDir = __DIR__ . '/../public/uploads/servicios/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = uniqid('srv_') . '.' . $extension;
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $fileName;
        }

        return false;
    }
}
