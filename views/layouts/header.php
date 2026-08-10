<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="GlamStudio - Salón de Estética de Alta Gama. Reserva tus citas de cejas, pestañas, uñas y depilación.">
    <title><?= isset($titulo) ? $titulo . ' - ' . APP_NAME : APP_NAME ?></title>
    
    <!-- Google Fonts: Outfit para un look moderno y premium -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Boxicons para iconos elegantes y limpios -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
    <!-- CSS Principal -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
    
    <!-- CSS Específicos -->
    <?php
    $currentPath = isset($_GET['url']) ? $_GET['url'] : 'home';
    if (strpos($currentPath, 'home') === 0 || $currentPath === '') {
        echo '<link rel="stylesheet" href="' . BASE_URL . '/public/css/home.css">';
    } elseif (strpos($currentPath, 'auth') === 0) {
        echo '<link rel="stylesheet" href="' . BASE_URL . '/public/css/forms.css">';
    } else {
        // Dashboards
        echo '<link rel="stylesheet" href="' . BASE_URL . '/public/css/dashboard.css">';
        echo '<link rel="stylesheet" href="' . BASE_URL . '/public/css/forms.css">'; // Para tablas, modales y formularios internos
    }
    ?>
</head>
<body>
    
    <!-- Navegación Principal -->
    <nav class="navbar">
        <div class="nav-container">
            <!-- Logo -->
            <a href="<?= BASE_URL ?>" class="nav-logo">
                <i class='bx bx-spa'></i>
                <span>GlamStudio</span>
            </a>

            <!-- Menú de enlaces (Desktop) -->
            <ul class="nav-links">
                <li><a href="<?= BASE_URL ?>/home#servicios">Servicios</a></li>
                <li><a href="<?= BASE_URL ?>/home#nosotros">Nosotros</a></li>
                <li><a href="<?= BASE_URL ?>/home#contacto">Contacto</a></li>
            </ul>

            <!-- Acciones de usuario -->
            <div class="nav-actions">
                <?php if (isset($currentUser) && $currentUser !== null): ?>
                    
                    <div class="user-dropdown">
                        <button class="btn-dropdown">
                            <i class='bx bx-user-circle'></i> 
                            <?= htmlspecialchars($currentUser->nombre) ?>
                            <i class='bx bx-chevron-down'></i>
                        </button>
                        <div class="dropdown-content">
                            <?php if ($currentUser->nombre_rol === 'Admin' || $currentUser->nombre_rol === 'Empleado'): ?>
                                <a href="<?= BASE_URL ?>/admin/dashboard"><i class='bx bx-grid-alt'></i> Panel de Control</a>
                            <?php else: ?>
                                <a href="<?= BASE_URL ?>/cliente/dashboard"><i class='bx bx-calendar-event'></i> Mis Citas</a>
                            <?php endif; ?>
                            <a href="<?= BASE_URL ?>/auth/logout" class="text-danger"><i class='bx bx-log-out'></i> Cerrar Sesión</a>
                        </div>
                    </div>

                <?php else: ?>
                    <a href="<?= BASE_URL ?>/auth/login" class="btn btn-outline">Iniciar Sesión</a>
                    <a href="<?= BASE_URL ?>/auth/registro" class="btn btn-primary">Regístrate</a>
                <?php endif; ?>
            </div>

            <!-- Botón menú móvil -->
            <button class="nav-toggle" id="navToggle">
                <i class='bx bx-menu'></i>
            </button>
        </div>
        
        <!-- Menú Móvil -->
        <div class="mobile-menu" id="mobileMenu">
            <a href="<?= BASE_URL ?>/home#servicios">Servicios</a>
            <a href="<?= BASE_URL ?>/home#nosotros">Nosotros</a>
            <a href="<?= BASE_URL ?>/home#contacto">Contacto</a>
            <hr>
            <?php if (isset($currentUser) && $currentUser !== null): ?>
                <?php if ($currentUser->nombre_rol === 'Admin' || $currentUser->nombre_rol === 'Empleado'): ?>
                    <a href="<?= BASE_URL ?>/admin/dashboard">Panel de Control</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/cliente/dashboard">Mis Citas</a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/auth/logout">Cerrar Sesión</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/auth/login">Iniciar Sesión</a>
                <a href="<?= BASE_URL ?>/auth/registro">Regístrate</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Contenedor de Alertas Flash Globales -->
    <div class="flash-container">
        <?php if (isset($flashSuccess)): ?>
            <div class="alert alert-success">
                <i class='bx bx-check-circle'></i>
                <span><?= htmlspecialchars($flashSuccess) ?></span>
                <button class="close-alert"><i class='bx bx-x'></i></button>
            </div>
        <?php endif; ?>

        <?php if (isset($flashError)): ?>
            <div class="alert alert-danger">
                <i class='bx bx-error-circle'></i>
                <span><?= htmlspecialchars($flashError) ?></span>
                <button class="close-alert"><i class='bx bx-x'></i></button>
            </div>
        <?php endif; ?>
    </div>
