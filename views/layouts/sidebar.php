<?php
/**
 * GlamStudio - Sidebar para Dashboards
 * 
 * Se muestra solo para usuarios autenticados (Admin, Empleado, Cliente).
 * Sus enlaces cambian según el rol.
 */

// Si por alguna razón llega aquí sin sesión, no mostrar nada
if (!isset($currentUser) || $currentUser === null) {
    return;
}

$rol = $currentUser->nombre_rol;
// Obtener controlador actual para marcar como activo
$currentController = isset($_GET['url']) ? explode('/', $_GET['url'])[0] : 'home';
?>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="user-info">
            <div class="user-avatar">
                <i class='bx bx-user'></i>
            </div>
            <div class="user-details">
                <span class="user-name"><?= htmlspecialchars($currentUser->nombre . ' ' . $currentUser->apellido) ?></span>
                <span class="user-role badge badge-<?= strtolower($rol) ?>"><?= $rol ?></span>
            </div>
        </div>
        <button class="close-sidebar" id="closeSidebar"><i class='bx bx-x'></i></button>
    </div>

    <ul class="sidebar-menu">
        
        <?php if ($rol === 'Admin'): ?>
            <!-- Menú Admin -->
            <li class="menu-title">Principal</li>
            <li>
                <a href="<?= BASE_URL ?>/admin/dashboard" class="<?= $currentController === 'admin' && (!isset($_GET['url']) || strpos($_GET['url'], 'dashboard') !== false) ? 'active' : '' ?>">
                    <i class='bx bx-grid-alt'></i> Panel de Control
                </a>
            </li>
            
            <li class="menu-title">Gestión</li>
            <li>
                <a href="<?= BASE_URL ?>/reserva/index" class="<?= $currentController === 'reserva' ? 'active' : '' ?>">
                    <i class='bx bx-calendar'></i> Reservas
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/usuario/index" class="<?= $currentController === 'usuario' ? 'active' : '' ?>">
                    <i class='bx bx-group'></i> Usuarios y Staff
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/servicio/index" class="<?= $currentController === 'servicio' ? 'active' : '' ?>">
                    <i class='bx bx-list-ul'></i> Servicios
                </a>
            </li>
            
            <li class="menu-title">Configuración</li>
            <li>
                <a href="<?= BASE_URL ?>/horario/index" class="<?= $currentController === 'horario' ? 'active' : '' ?>">
                    <i class='bx bx-time-five'></i> Horarios
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/reporte/index" class="<?= $currentController === 'reporte' ? 'active' : '' ?>">
                    <i class='bx bx-bar-chart-alt-2'></i> Reportes
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/reporte/auditoria" class="<?= $currentController === 'reporte' && strpos($_GET['url'] ?? '', 'auditoria') !== false ? 'active' : '' ?>">
                    <i class='bx bx-history'></i> Auditoría
                </a>
            </li>

        <?php elseif ($rol === 'Empleado'): ?>
            <!-- Menú Empleado (Esteticista) -->
            <li class="menu-title">Mi Espacio</li>
            <li>
                <a href="<?= BASE_URL ?>/admin/dashboard" class="<?= $currentController === 'admin' ? 'active' : '' ?>">
                    <i class='bx bx-grid-alt'></i> Mi Agenda Hoy
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/reserva/index" class="<?= $currentController === 'reserva' ? 'active' : '' ?>">
                    <i class='bx bx-calendar-check'></i> Todas Mis Citas
                </a>
            </li>

        <?php elseif ($rol === 'Cliente'): ?>
            <!-- Menú Cliente -->
            <li class="menu-title">Mi Cuenta</li>
            <li>
                <a href="<?= BASE_URL ?>/cliente/dashboard" class="<?= $currentController === 'cliente' ? 'active' : '' ?>">
                    <i class='bx bx-grid-alt'></i> Resumen
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/reserva/index" class="<?= $currentController === 'reserva' && (!isset($_GET['url']) || strpos($_GET['url'], 'create') === false) ? 'active' : '' ?>">
                    <i class='bx bx-calendar-event'></i> Mis Citas
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/reserva/create" class="<?= $currentController === 'reserva' && strpos($_GET['url'] ?? '', 'create') !== false ? 'active' : '' ?>">
                    <i class='bx bx-plus-circle'></i> Agendar Nueva Cita
                </a>
            </li>
        <?php endif; ?>
        
        <li class="menu-divider"></li>
        <li>
            <a href="<?= BASE_URL ?>" class="<?= $currentController === 'home' ? 'active' : '' ?>">
                <i class='bx bx-home-alt'></i> Volver al Inicio
            </a>
        </li>
    </ul>
</aside>
