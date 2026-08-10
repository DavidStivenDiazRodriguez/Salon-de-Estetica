<?php
/**
 * GlamStudio - Controlador de Dashboard Admin
 * 
 * Gestiona la vista principal del panel de administración
 * y métricas generales del salón.
 */

class AdminController
{
    private $reservaModel;
    private $usuarioModel;
    private $servicioModel;

    public function __construct()
    {
        AuthMiddleware::requireStaff(); // Admin y Empleados (cada uno ve lo suyo en la vista)
        
        require_once MODELS_PATH . 'ReservaModel.php';
        require_once MODELS_PATH . 'UsuarioModel.php';
        require_once MODELS_PATH . 'ServicioModel.php';
        
        $this->reservaModel = new ReservaModel();
        $this->usuarioModel = new UsuarioModel();
        $this->servicioModel = new ServicioModel();
    }

    /**
     * Muestra el dashboard principal.
     */
    public function dashboard()
    {
        $payload = AuthMiddleware::getCurrentUser();
        
        if ($payload->nombre_rol === 'Admin') {
            $this->renderAdminDashboard();
        } else {
            $this->renderEmpleadoDashboard($payload->id_usuario);
        }
    }

    /**
     * Dashboard específico para Administradores (Métricas completas).
     */
    private function renderAdminDashboard()
    {
        // Obtener métricas rápidas
        $hoy = date('Y-m-d');
        $inicioSemana = date('Y-m-d', strtotime('monday this week'));
        $finSemana = date('Y-m-d', strtotime('sunday this week'));
        $inicioMes = date('Y-m-01');
        $finMes = date('Y-m-t');

        $citasHoy = $this->reservaModel->count(['fecha' => $hoy, 'estado' => 'Confirmada']);
        $ingresosMes = $this->reservaModel->getTotalRevenue($inicioMes, $finMes);
        $totalClientes = $this->usuarioModel->count('Activo'); // Clientes activos
        
        // Obtener citas del día
        $reservasHoy = $this->reservaModel->getAll(['fecha' => $hoy]);

        Response::renderDashboard('admin/dashboard', [
            'citasHoy'      => $citasHoy,
            'ingresosMes'   => $ingresosMes,
            'totalClientes' => $totalClientes,
            'reservasHoy'   => $reservasHoy,
            'titulo'        => 'Panel de Control'
        ]);
    }

    /**
     * Dashboard específico para Empleados (Solo sus citas).
     */
    private function renderEmpleadoDashboard($idEmpleado)
    {
        $hoy = date('Y-m-d');
        
        // Obtener solo las citas de este empleado para hoy
        $misCitasHoy = $this->reservaModel->getAll([
            'fecha' => $hoy,
            'id_esteticista' => $idEmpleado
        ]);

        $pendientes = 0;
        $finalizadas = 0;

        foreach ($misCitasHoy as $cita) {
            if (in_array($cita['estado_actual'], ['Confirmada', 'En proceso'])) {
                $pendientes++;
            } else if ($cita['estado_actual'] === 'Finalizada') {
                $finalizadas++;
            }
        }

        Response::renderDashboard('empleado/dashboard', [
            'misCitasHoy' => $misCitasHoy,
            'pendientes'  => $pendientes,
            'finalizadas' => $finalizadas,
            'titulo'      => 'Mi Agenda de Hoy'
        ]);
    }
}
