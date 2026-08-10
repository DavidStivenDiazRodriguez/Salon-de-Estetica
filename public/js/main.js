/**
 * GlamStudio - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // 1. Mobile Navbar Toggle
    const navToggle = document.getElementById('navToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    
    if (navToggle && mobileMenu) {
        navToggle.addEventListener('click', function() {
            mobileMenu.classList.toggle('show');
            
            // Cambiar icono
            const icon = this.querySelector('i');
            if (mobileMenu.classList.contains('show')) {
                icon.classList.remove('bx-menu');
                icon.classList.add('bx-x');
            } else {
                icon.classList.remove('bx-x');
                icon.classList.add('bx-menu');
            }
        });
    }

    // 2. Sidebar Toggle (Dashboards)
    const closeSidebarBtn = document.getElementById('closeSidebar');
    const sidebar = document.getElementById('sidebar');
    
    if (sidebar) {
        // En móviles, si no existe el botón de toggle en el header, podemos inyectar uno en el JS o que el nav-mobile lo maneje
        // Añadiremos un listener global por si existe un elemento con id 'sidebarToggle'
        const sidebarToggle = document.getElementById('sidebarToggle');
        
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.add('open');
            });
        }
        
        if (closeSidebarBtn) {
            closeSidebarBtn.addEventListener('click', () => {
                sidebar.classList.remove('open');
            });
        }
    }

    // 3. Auto-ocultar Alertas Flash después de 5 segundos
    const alerts = document.querySelectorAll('.flash-container .alert');
    if (alerts.length > 0) {
        setTimeout(() => {
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);
    }

    // Botón para cerrar alertas manualmente
    const closeAlerts = document.querySelectorAll('.close-alert');
    closeAlerts.forEach(btn => {
        btn.addEventListener('click', function() {
            const alert = this.parentElement;
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        });
    });

    // 4. Cerrar Modales al hacer clic fuera del contenido
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            closeModal(event.target.id);
        }
    };
});

// Funciones Globales para Modales (Debe estar fuera del DOMContentLoaded para ser llamadas desde onclick="" en HTML)

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('show');
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('show');
    }
}
