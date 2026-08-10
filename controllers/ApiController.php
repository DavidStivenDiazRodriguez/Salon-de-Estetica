<?php
/**
 * GlamStudio - Controlador de API REST interna
 * 
 * Expone endpoints JSON utilizados por AJAX/Fetch API desde el frontend.
 * (Ej: Consultar horas disponibles en el calendario, precio de servicio).
 */

class ApiController
{
    private $reservaModel;
    private $horarioModel;
    private $bloqueoModel;
    private $servicioModel;
    private $empleadoServicioModel;

    public function __construct()
    {
        // La API requiere autenticación por defecto, excepto para rutas públicas si las hubiera
        AuthMiddleware::requireAuth();
        
        require_once MODELS_PATH . 'ReservaModel.php';
        require_once MODELS_PATH . 'HorarioModel.php';
        require_once MODELS_PATH . 'BloqueoModel.php';
        require_once MODELS_PATH . 'ServicioModel.php';
        require_once MODELS_PATH . 'EmpleadoServicioModel.php';
        
        $this->reservaModel = new ReservaModel();
        $this->horarioModel = new HorarioModel();
        $this->bloqueoModel = new BloqueoModel();
        $this->servicioModel = new ServicioModel();
        $this->empleadoServicioModel = new EmpleadoServicioModel();
    }

    /**
     * Endpoint: GET /api/horasDisponibles
     * 
     * Retorna los slots horarios disponibles para una fecha y esteticista.
     * Considera: horario del salón, bloqueos de calendario, duración del servicio
     * y reservas existentes.
     * 
     * Parámetros GET:
     * - fecha (Y-m-d)
     * - id_esteticista
     * - id_servicio
     */
    public function horasDisponibles()
    {
        $fecha = $_GET['fecha'] ?? null;
        $idEsteticista = $_GET['id_esteticista'] ?? null;
        $idServicio = $_GET['id_servicio'] ?? null;

        if (!$fecha || !$idEsteticista || !$idServicio) {
            Response::error('Parámetros incompletos (fecha, id_esteticista, id_servicio requeridos).');
        }

        // 1. Validar si el salón abre en esa fecha
        $horarioDia = $this->horarioModel->isOpenOnDate($fecha);
        if (!$horarioDia) {
            Response::success('Salón cerrado', ['horas' => []]);
        }

        // 2. Obtener bloqueos de calendario para la fecha
        $bloqueos = $this->bloqueoModel->getActive();
        $estaBloqueadoTodoElDia = false;

        foreach ($bloqueos as $bloqueo) {
            $inicioBloqueo = date('Y-m-d', strtotime($bloqueo['fecha_inicio']));
            $finBloqueo = date('Y-m-d', strtotime($bloqueo['fecha_fin']));
            
            if ($fecha >= $inicioBloqueo && $fecha <= $finBloqueo) {
                // Simplificación: si la fecha cae en un bloqueo, consideramos todo el día bloqueado
                // (Para bloqueos parciales se requeriría una lógica más compleja cruzando horas)
                $estaBloqueadoTodoElDia = true;
                break;
            }
        }

        if ($estaBloqueadoTodoElDia) {
            Response::success('Día bloqueado', ['horas' => []]);
        }

        // 3. Validar si la esteticista presta el servicio
        if (!$this->empleadoServicioModel->isAssigned($idEsteticista, $idServicio)) {
            Response::error('La esteticista no presta el servicio seleccionado.');
        }

        // 4. Obtener duración del servicio
        $servicio = $this->servicioModel->getById($idServicio);
        if (!$servicio) {
            Response::error('Servicio no encontrado.');
        }
        $duracion = (int) $servicio['duracion_minutos'];

        // 5. Obtener reservas existentes para esa fecha y esteticista
        $ocupados = $this->reservaModel->getOccupiedSlots($fecha, $idEsteticista);

        // 6. Generar slots disponibles
        $apertura = strtotime($fecha . ' ' . $horarioDia['hora_apertura']);
        $cierre = strtotime($fecha . ' ' . $horarioDia['hora_cierre']);
        
        // Si es hoy, no permitir horas pasadas
        if ($fecha === date('Y-m-d')) {
            $ahora = time();
            // Dar un margen de 1 hora mínimo para reservas en el mismo día
            $margen = $ahora + 3600;
            if ($apertura < $margen) {
                $apertura = ceil($margen / 1800) * 1800; // Redondear a la siguiente media hora
            }
        }

        $horasDisponibles = [];
        $intervalo = 30 * 60; // 30 minutos en segundos

        for ($tiempoActual = $apertura; $tiempoActual + ($duracion * 60) <= $cierre; $tiempoActual += $intervalo) {
            $horaPropuestaInicio = $tiempoActual;
            $horaPropuestaFin = $tiempoActual + ($duracion * 60);
            
            $solapamiento = false;

            // Verificar si este slot se cruza con alguna reserva existente
            foreach ($ocupados as $res) {
                $resInicio = strtotime($fecha . ' ' . $res['hora_inicio']);
                $resFin = strtotime($fecha . ' ' . $res['hora_fin']);

                // Lógica de solapamiento:
                // (InicioPropuesto < FinExistente) AND (FinPropuesto > InicioExistente)
                if ($horaPropuestaInicio < $resFin && $horaPropuestaFin > $resInicio) {
                    $solapamiento = true;
                    break;
                }
            }

            if (!$solapamiento) {
                $horasDisponibles[] = date('H:i', $horaPropuestaInicio);
            }
        }

        Response::success('Horas calculadas con éxito', ['horas' => $horasDisponibles]);
    }

    /**
     * Endpoint: GET /api/precioServicio
     * 
     * Retorna el precio y duración de un servicio.
     * 
     * Parámetros GET:
     * - id_servicio
     */
    public function precioServicio()
    {
        $idServicio = $_GET['id_servicio'] ?? null;

        if (!$idServicio) {
            Response::error('ID de servicio requerido.');
        }

        $servicio = $this->servicioModel->getPrice($idServicio);

        if ($servicio) {
            Response::success('Servicio encontrado', [
                'precio' => $servicio['precio'],
                'duracion' => $servicio['duracion_minutos']
            ]);
        } else {
            Response::error('Servicio no encontrado o inactivo.', null, 404);
        }
    }

    /**
     * Endpoint: GET /api/esteticistasPorServicio
     * 
     * Retorna la lista de esteticistas que pueden realizar un servicio.
     * 
     * Parámetros GET:
     * - id_servicio
     */
    public function esteticistasPorServicio()
    {
        $idServicio = $_GET['id_servicio'] ?? null;

        if (!$idServicio) {
            Response::error('ID de servicio requerido.');
        }

        $empleados = $this->empleadoServicioModel->getEmpleadosByServicio($idServicio);
        
        Response::success('Esteticistas encontrados', ['empleados' => $empleados]);
    }
}
