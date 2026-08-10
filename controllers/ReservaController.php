<?php
/**
 * GlamStudio - Controlador de Reservas
 * 
 * Gestiona el agendamiento de citas, cancelaciones y cambios de estado.
 * Lógica compartida entre admin, empleados y clientes (con restricciones).
 */

class ReservaController
{
    private $reservaModel;
    private $servicioModel;
    private $usuarioModel;
    private $empleadoServicioModel;

    public function __construct()
    {
        AuthMiddleware::requireAuth(); // Requiere estar logueado como mínimo
        
        require_once MODELS_PATH . 'ReservaModel.php';
        require_once MODELS_PATH . 'ServicioModel.php';
        require_once MODELS_PATH . 'UsuarioModel.php';
        require_once MODELS_PATH . 'EmpleadoServicioModel.php';
        
        $this->reservaModel = new ReservaModel();
        $this->servicioModel = new ServicioModel();
        $this->usuarioModel = new UsuarioModel();
        $this->empleadoServicioModel = new EmpleadoServicioModel();
    }

    /**
     * Lista las reservas según el rol del usuario.
     */
    public function index()
    {
        $payload = AuthMiddleware::getCurrentUser();
        $rol = $payload->nombre_rol;
        $idUsuario = $payload->id_usuario;

        $estado = $_GET['estado'] ?? null;
        $fecha = $_GET['fecha'] ?? null;

        $filtros = [];
        if ($estado) $filtros['estado'] = $estado;
        if ($fecha) $filtros['fecha'] = $fecha;

        // Restringir visibilidad según rol
        if ($rol === 'Cliente') {
            $filtros['id_cliente'] = $idUsuario;
            $reservas = $this->reservaModel->getAll($filtros);
            Response::renderDashboard('cliente/reservas', [
                'reservas' => $reservas,
                'filtroEstado' => $estado,
                'filtroFecha' => $fecha,
                'titulo' => 'Mis Reservas'
            ]);
        } else if ($rol === 'Empleado') {
            $filtros['id_esteticista'] = $idUsuario;
            $reservas = $this->reservaModel->getAll($filtros);
            Response::renderDashboard('empleado/reservas', [
                'reservas' => $reservas,
                'filtroEstado' => $estado,
                'filtroFecha' => $fecha,
                'titulo' => 'Mis Citas Asignadas'
            ]);
        } else { // Admin
            $reservas = $this->reservaModel->getAll($filtros);
            Response::renderDashboard('admin/reservas', [
                'reservas' => $reservas,
                'filtroEstado' => $estado,
                'filtroFecha' => $fecha,
                'titulo' => 'Todas las Reservas'
            ]);
        }
    }

    /**
     * Muestra el formulario para crear una nueva reserva.
     */
    public function create()
    {
        $payload = AuthMiddleware::getCurrentUser();
        $rol = $payload->nombre_rol;

        // Obtener servicios y esteticistas para los selects
        $servicios = $this->servicioModel->getAll('Activo');
        $esteticistas = $this->usuarioModel->getByRole('Empleado');

        $data = [
            'servicios' => $servicios,
            'esteticistas' => $esteticistas,
            'titulo' => 'Agendar Nueva Cita'
        ];

        // Si es admin o empleado, pueden seleccionar al cliente
        if ($rol === 'Admin' || $rol === 'Empleado') {
            $data['clientes'] = $this->usuarioModel->getByRole('Cliente');
            Response::renderDashboard('admin/reserva_form', $data);
        } else {
            // El cliente no selecciona cliente, es él mismo
            Response::renderDashboard('cliente/reserva_form', $data);
        }
    }

    /**
     * Procesa la creación de una reserva.
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect('reserva/index');
        }

        if (!AuthMiddleware::validateCSRF()) {
            Response::redirectWithError('reserva/create', 'Token de seguridad inválido.');
        }

        $payload = AuthMiddleware::getCurrentUser();
        $rol = $payload->nombre_rol;

        $val = new Validator($_POST);
        $val->required('id_servicio')->numeric('id_servicio')
            ->required('id_esteticista')->numeric('id_esteticista')
            ->required('fecha_reserva')->date('fecha_reserva')
            ->required('hora_inicio')->time('hora_inicio');

        // Si es admin o empleado, deben proveer id_cliente
        if ($rol === 'Admin' || $rol === 'Empleado') {
            $val->required('id_cliente')->numeric('id_cliente');
        }

        if ($val->fails()) {
            Response::redirectWithErrors('reserva/create', $val->getErrors(), $_POST);
        }

        $data = Validator::sanitizeAll($_POST);
        
        // Asignar cliente si es cliente el que hace la petición
        if ($rol === 'Cliente') {
            $data['id_cliente'] = $payload->id_usuario;
        }

        // Obtener precio del servicio
        $servicio = $this->servicioModel->getPrice($data['id_servicio']);
        if (!$servicio) {
            Response::redirectWithError('reserva/create', 'El servicio seleccionado no es válido o está inactivo.');
        }
        $data['monto_total'] = $servicio['precio'];
        $data['estado_actual'] = 'Confirmada'; // Toda nueva reserva entra como Confirmada

        // Verificar que la esteticista preste este servicio
        if (!$this->empleadoServicioModel->isAssigned($data['id_esteticista'], $data['id_servicio'])) {
            Response::redirectWithError('reserva/create', 'El/la esteticista seleccionada no ofrece este servicio.');
        }

        try {
            $idReserva = $this->reservaModel->create($data);
            
            if ($idReserva) {
                AuditLogger::logCrud($payload->id_usuario, 'CREAR', 'reservas', $idReserva);
                Response::redirectWithSuccess('reserva/index', 'Cita agendada exitosamente.');
            } else {
                Response::redirectWithError('reserva/create', 'Error desconocido al agendar la cita.');
            }
        } catch (\PDOException $e) {
            // Capturar error lanzado por el TRIGGER de solapamiento
            if (strpos($e->getMessage(), 'Solapamiento detectado') !== false) {
                Response::redirectWithError('reserva/create', 'El horario seleccionado no está disponible. Por favor, elige otra hora o esteticista.');
            } else if (strpos($e->getMessage(), 'Fuera del horario') !== false) {
                Response::redirectWithError('reserva/create', 'La hora seleccionada está fuera de nuestro horario de atención.');
            } else {
                // Loguear error real y mostrar genérico
                error_log('Error PDO en reserva: ' . $e->getMessage());
                Response::redirectWithError('reserva/create', 'Ocurrió un error en la base de datos al agendar la cita.');
            }
        }
    }

    /**
     * Actualiza el estado de una reserva.
     */
    public function updateStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Response::redirect('reserva/index');
        }

        if (!AuthMiddleware::validateCSRF()) {
            Response::redirectWithError('reserva/index', 'Token de seguridad inválido.');
        }

        $idReserva = $_POST['id_reserva'] ?? null;
        $nuevoEstado = $_POST['estado'] ?? null;
        
        if (!$idReserva || !$nuevoEstado) {
            Response::redirectWithError('reserva/index', 'Datos incompletos.');
        }

        $payload = AuthMiddleware::getCurrentUser();
        $rol = $payload->nombre_rol;

        // Validación de permisos según rol
        $estadosPermitidos = [];
        if ($rol === 'Admin') {
            $estadosPermitidos = ['Confirmada', 'En proceso', 'Finalizada', 'Cancelada', 'No asistió'];
        } else if ($rol === 'Empleado') {
            $estadosPermitidos = ['En proceso', 'Finalizada', 'No asistió'];
        } else if ($rol === 'Cliente') {
            $estadosPermitidos = ['Cancelada']; // El cliente solo puede cancelar
        }

        if (!in_array($nuevoEstado, $estadosPermitidos)) {
            Response::redirectWithError('reserva/index', 'No tienes permisos para cambiar a ese estado.');
        }

        // Si es cliente o empleado, verificar que la reserva sea suya
        $reserva = $this->reservaModel->getById($idReserva);
        if (!$reserva) {
            Response::redirectWithError('reserva/index', 'Reserva no encontrada.');
        }

        if ($rol === 'Cliente' && $reserva['id_cliente'] != $payload->id_usuario) {
            Response::redirectWithError('reserva/index', 'Acceso denegado a esta reserva.');
        }

        if ($rol === 'Empleado' && $reserva['id_esteticista'] != $payload->id_usuario) {
            Response::redirectWithError('reserva/index', 'No puedes modificar citas asignadas a otra persona.');
        }

        // No permitir cambiar si ya está finalizada o cancelada
        if (in_array($reserva['estado_actual'], ['Finalizada', 'Cancelada', 'No asistió'])) {
            Response::redirectWithError('reserva/index', 'No se puede modificar una reserva que ya está ' . $reserva['estado_actual']);
        }

        $success = $this->reservaModel->updateStatus($idReserva, $nuevoEstado);

        if ($success) {
            // El trigger trg_historial_estado_reserva se encarga de crear el registro de historial
            AuditLogger::logCambioEstado($payload->id_usuario, $idReserva, $reserva['estado_actual'], $nuevoEstado);
            Response::redirectWithSuccess('reserva/index', "Reserva actualizada a: $nuevoEstado");
        } else {
            Response::redirectWithError('reserva/index', 'Error al actualizar el estado.');
        }
    }
}
