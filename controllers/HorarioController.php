<?php
/**
 * GlamStudio - Controlador de Horarios y Bloqueos
 * 
 * Gestiona los horarios de atención y los bloqueos de calendario.
 * Solo accesible por administradores.
 */

class HorarioController
{
    private $horarioModel;
    private $bloqueoModel;

    public function __construct()
    {
        AuthMiddleware::requireAdmin();
        
        require_once MODELS_PATH . 'HorarioModel.php';
        require_once MODELS_PATH . 'BloqueoModel.php';
        
        $this->horarioModel = new HorarioModel();
        $this->bloqueoModel = new BloqueoModel();
    }

    /**
     * Muestra la vista de configuración de horarios y bloqueos.
     */
    public function index()
    {
        $horarios = $this->horarioModel->getAll();
        $bloqueos = $this->bloqueoModel->getActive();

        Response::renderDashboard('admin/horarios', [
            'horarios' => $horarios,
            'bloqueos' => $bloqueos,
            'titulo'   => 'Configuración de Calendario'
        ]);
    }

    /**
     * Actualiza el horario de atención de la semana.
     */
    public function updateHorarios()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect('horario/index');
        }

        if (!AuthMiddleware::validateCSRF()) {
            Response::redirectWithError('horario/index', 'Token de seguridad inválido.');
        }

        $horariosPost = $_POST['horarios'] ?? [];
        $exito = true;

        foreach ($horariosPost as $idHorario => $datos) {
            $estado = isset($datos['estado']) && $datos['estado'] === 'Activo' ? 'Activo' : 'Inactivo';
            $apertura = $datos['hora_apertura'] ?? '08:00';
            $cierre = $datos['hora_cierre'] ?? '18:00';

            // Validar formato de hora simple (HH:MM)
            if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $apertura) || 
                !preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $cierre)) {
                $exito = false;
                continue; // Saltar este registro si el formato es inválido
            }

            $updateData = [
                'hora_apertura' => $apertura,
                'hora_cierre'   => $cierre,
                'estado'        => $estado
            ];

            if (!$this->horarioModel->update($idHorario, $updateData)) {
                $exito = false;
            }
        }

        $currentUser = AuthMiddleware::getCurrentUserId();
        AuditLogger::log($currentUser, 'ACTUALIZAR_HORARIOS', 'horarios_estetica', null, 'Actualización masiva de horarios');

        if ($exito) {
            Response::redirectWithSuccess('horario/index', 'Horarios actualizados exitosamente.');
        } else {
            Response::redirectWithError('horario/index', 'Se actualizaron los horarios, pero algunos tuvieron errores de formato.');
        }
    }

    /**
     * Crea un nuevo bloqueo de calendario.
     */
    public function storeBloqueo()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect('horario/index');
        }

        if (!AuthMiddleware::validateCSRF()) {
            Response::redirectWithError('horario/index', 'Token de seguridad inválido.');
        }

        $val = new Validator($_POST);
        $val->required('fecha_inicio')->date('fecha_inicio', 'Y-m-d\TH:i')
            ->required('fecha_fin')->date('fecha_fin', 'Y-m-d\TH:i')
            ->maxLength('motivo', 255);

        if ($val->fails()) {
            Response::redirectWithErrors('horario/index', $val->getErrors(), $_POST);
        }

        $data = Validator::sanitizeAll($_POST);
        
        // Validar que fecha_fin sea mayor a fecha_inicio
        if (strtotime($data['fecha_fin']) <= strtotime($data['fecha_inicio'])) {
            Response::redirectWithError('horario/index', 'La fecha y hora de fin debe ser posterior al inicio.');
        }

        $currentUser = AuthMiddleware::getCurrentUserId();
        $data['id_usuario_bloqueo'] = $currentUser;

        $idBloqueo = $this->bloqueoModel->create($data);

        if ($idBloqueo) {
            AuditLogger::logCrud($currentUser, 'CREAR', 'bloqueos_calendario', $idBloqueo);
            Response::redirectWithSuccess('horario/index', 'Bloqueo creado exitosamente.');
        } else {
            Response::redirectWithError('horario/index', 'Error al crear el bloqueo.');
        }
    }

    /**
     * Elimina un bloqueo de calendario.
     */
    public function deleteBloqueo()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect('horario/index');
        }

        if (!AuthMiddleware::validateCSRF()) {
            Response::redirectWithError('horario/index', 'Token de seguridad inválido.');
        }

        $idBloqueo = $_POST['id_bloqueo'] ?? null;
        
        if (!$idBloqueo) {
            Response::redirectWithError('horario/index', 'ID de bloqueo no proporcionado.');
        }

        $success = $this->bloqueoModel->delete($idBloqueo);

        if ($success) {
            $currentUser = AuthMiddleware::getCurrentUserId();
            AuditLogger::logCrud($currentUser, 'ELIMINAR', 'bloqueos_calendario', $idBloqueo);
            Response::redirectWithSuccess('horario/index', 'Bloqueo eliminado exitosamente.');
        } else {
            Response::redirectWithError('horario/index', 'Error al eliminar el bloqueo.');
        }
    }
}
