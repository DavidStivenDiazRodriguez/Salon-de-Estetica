    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-col">
                <a href="<?= BASE_URL ?>" class="footer-logo">
                    <i class='bx bx-spa'></i> GlamStudio
                </a>
                <p class="footer-desc">
                    Tu belleza en manos de expertos. Diseño de cejas, extensiones de pestañas y uñas perfectas en un ambiente de alta gama.
                </p>
                <div class="social-links">
                    <a href="#"><i class='bx bxl-instagram'></i></a>
                    <a href="#"><i class='bx bxl-facebook'></i></a>
                    <a href="#"><i class='bx bxl-tiktok'></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h3>Enlaces Rápidos</h3>
                <ul>
                    <li><a href="<?= BASE_URL ?>/home#servicios">Servicios</a></li>
                    <li><a href="<?= BASE_URL ?>/home#nosotros">Nosotros</a></li>
                    <li><a href="<?= BASE_URL ?>/home#contacto">Contacto</a></li>
                    <li><a href="<?= BASE_URL ?>/auth/login">Reserva tu Cita</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Contacto</h3>
                <ul class="contact-info">
                    <li><i class='bx bx-map'></i> Calle Principal #123, Ciudad</li>
                    <li><i class='bx bx-phone'></i> +57 (300) 123-4567</li>
                    <li><i class='bx bx-envelope'></i> contacto@glamstudio.com</li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Horario</h3>
                <ul class="schedule-info">
                    <li><span>Lunes - Viernes:</span> 8:00 AM - 6:00 PM</li>
                    <li><span>Sábado:</span> 8:00 AM - 6:00 PM</li>
                    <li><span>Domingo:</span> Cerrado</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> GlamStudio. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- Scripts Principales -->
    <script>
        const BASE_URL = '<?= BASE_URL ?>';
    </script>
    <script src="<?= BASE_URL ?>/public/js/main.js"></script>
</body>
</html>
