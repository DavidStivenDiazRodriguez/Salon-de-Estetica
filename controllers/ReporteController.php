<?php
/**
 * GlamStudio - Controlador de Reportes y Auditoría
 * 
 * Gestiona la visualización de métricas y los logs del sistema.
 * Solo accesible por administradores.
 */

class ReporteController
{
    private $reservaModel;
    private $logAuditoriaModel;

    public function __construct()
    {
        AuthMiddleware::requireAdmin();
        
        require_once MODELS_PATH . 'ReservaModel.php';
        require_once MODELS_PATH . 'LogAuditoriaModel.php';
        
        $this->reservaModel = new ReservaModel();
        $this->logAuditoriaModel = new LogAuditoriaModel();
    }

    /**
     * Muestra la vista principal de reportes.
     */
    public function index()
    {
        // Valores por defecto: últimos 30 días
        $fechaHasta = date('Y-m-d');
        $fechaDesde = date('Y-m-d', strtotime('-30 days'));

        if (isset($_GET['fecha_desde']) && !empty($_GET['fecha_desde'])) {
            $fechaDesde = $_GET['fecha_desde'];
        }
        
        if (isset($_GET['fecha_hasta']) && !empty($_GET['fecha_hasta'])) {
            $fechaHasta = $_GET['fecha_hasta'];
        }

        // Obtener ingresos totales en el rango
        $ingresos = $this->reservaModel->getTotalRevenue($fechaDesde, $fechaHasta);
        
        // Obtener servicios más populares (Top 5)
        $serviciosPopulares = $this->reservaModel->getPopularServices(5);

        // Obtener desglose de reservas por estado en el rango
        $reservasCompletadas = $this->reservaModel->count([
            'fecha_desde' => $fechaDesde,
            'fecha_hasta' => $fechaHasta,
            'estado'      => 'Finalizada'
        ]);
        
        $reservasCanceladas = $this->reservaModel->count([
            'fecha_desde' => $fechaDesde,
            'fecha_hasta' => $fechaHasta,
            'estado'      => 'Cancelada'
        ]);
        
        $reservasNoAsistio = $this->reservaModel->count([
            'fecha_desde' => $fechaDesde,
            'fecha_hasta' => $fechaHasta,
            'estado'      => 'No asistió'
        ]);

        Response::renderDashboard('admin/reportes', [
            'fechaDesde'          => $fechaDesde,
            'fechaHasta'          => $fechaHasta,
            'ingresos'            => $ingresos,
            'serviciosPopulares'  => $serviciosPopulares,
            'reservasCompletadas' => $reservasCompletadas,
            'reservasCanceladas'  => $reservasCanceladas,
            'reservasNoAsistio'   => $reservasNoAsistio,
            'titulo'              => 'Reportes y Métricas'
        ]);
    }

    /**
     * Muestra la vista de auditoría (logs del sistema).
     */
    public function auditoria()
    {
        $filtros = [];
        
        if (!empty($_GET['accion'])) {
            $filtros['accion'] = $_GET['accion'];
        }
        if (!empty($_GET['tabla'])) {
            $filtros['tabla_afectada'] = $_GET['tabla'];
        }
        if (!empty($_GET['fecha_desde'])) {
            $filtros['fecha_desde'] = $_GET['fecha_desde'];
        }
        if (!empty($_GET['fecha_hasta'])) {
            $filtros['fecha_hasta'] = $_GET['fecha_hasta'];
        }

        // Paginación
        $pagina = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limite = 50; // Logs por página
        $offset = ($pagina - 1) * $limite;

        $logs = $this->logAuditoriaModel->getAll($filtros, $limite, $offset);
        $totalLogs = $this->logAuditoriaModel->count($filtros);
        $totalPaginas = ceil($totalLogs / $limite);

        // Para selects de filtros
        $acciones = $this->logAuditoriaModel->getUniqueActions();
        $tablas = $this->logAuditoriaModel->getUniqueTables();

        Response::renderDashboard('admin/auditoria', [
            'logs'         => $logs,
            'acciones'     => $acciones,
            'tablas'       => $tablas,
            'filtros'      => $_GET, // Para mantener el estado del formulario
            'paginaActual' => $pagina,
            'totalPaginas' => $totalPaginas,
            'titulo'       => 'Auditoría del Sistema'
        ]);
    }
}
