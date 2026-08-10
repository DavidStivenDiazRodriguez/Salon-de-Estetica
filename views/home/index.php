<!-- 
    GlamStudio - Landing Page 
    Sección Hero con diseño limpio, llamadas a la acción y 
    secciones de servicios y sobre nosotros.
-->

<!-- Sección Hero -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1 class="animate-fade-in-up">Revela tu mejor versión</h1>
        <p class="hero-subtitle animate-fade-in-up delay-1">
            Diseño de cejas, pestañas perfectas y uñas impecables en un ambiente diseñado para tu relajación y belleza.
        </p>
        <div class="hero-actions animate-fade-in-up delay-2">
            <a href="<?= BASE_URL ?>/auth/login" class="btn btn-primary btn-lg">Reserva tu Cita</a>
            <a href="#servicios" class="btn btn-outline-light btn-lg">Explorar Servicios</a>
        </div>
    </div>
</section>

<!-- Sección Servicios Destacados -->
<section id="servicios" class="section services-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="subtitle">Lo que hacemos</span>
            <h2>Nuestros Servicios</h2>
            <div class="divider"></div>
        </div>

        <div class="services-grid">
            <!-- Cejas -->
            <div class="service-card">
                <div class="service-icon">
                    <i class='bx bx-face'></i>
                </div>
                <h3>Diseño de Cejas</h3>
                <p>Micropigmentación, laminado y diseño personalizado para resaltar tu mirada de forma natural.</p>
                <a href="<?= BASE_URL ?>/auth/login" class="service-link">Agendar <i class='bx bx-right-arrow-alt'></i></a>
            </div>

            <!-- Pestañas -->
            <div class="service-card">
                <div class="service-icon">
                    <i class='bx bx-show'></i>
                </div>
                <h3>Pestañas Perfectas</h3>
                <p>Extensiones clásicas, volumen ruso y realce para una mirada impactante y profunda.</p>
                <a href="<?= BASE_URL ?>/auth/login" class="service-link">Agendar <i class='bx bx-right-arrow-alt'></i></a>
            </div>

            <!-- Manos y Pies -->
            <div class="service-card">
                <div class="service-icon">
                    <i class='bx bx-spa'></i>
                </div>
                <h3>Manos y Pies</h3>
                <p>Spa, acrílicas, tech gel y manicure semi permanente con los mejores productos del mercado.</p>
                <a href="<?= BASE_URL ?>/auth/login" class="service-link">Agendar <i class='bx bx-right-arrow-alt'></i></a>
            </div>

            <!-- Depilación -->
            <div class="service-card">
                <div class="service-icon">
                    <i class='bx bx-water'></i>
                </div>
                <h3>Depilación</h3>
                <p>Técnicas con hilo y cera para una piel suave, uniforme y libre de vello cuidando tu piel.</p>
                <a href="<?= BASE_URL ?>/auth/login" class="service-link">Agendar <i class='bx bx-right-arrow-alt'></i></a>
            </div>
        </div>
    </div>
</section>

<!-- Sección Nosotros -->
<section id="nosotros" class="section about-section bg-light">
    <div class="container">
        <div class="about-grid">
            <div class="about-text">
                <span class="subtitle">Sobre Nosotros</span>
                <h2>Expertos en realzar tu belleza natural</h2>
                <div class="divider text-left"></div>
                <p>
                    En <strong>GlamStudio</strong> creemos que la belleza es un arte. Nuestro equipo de esteticistas altamente capacitadas se dedica a ofrecerte una experiencia de lujo, utilizando solo productos premium y las últimas técnicas del mercado.
                </p>
                <p>
                    Más que un salón, somos tu espacio de desconexión y cuidado personal. Cada detalle de nuestras instalaciones está pensado para brindarte tranquilidad mientras nosotros nos encargamos de resaltar lo mejor de ti.
                </p>
                <ul class="about-features">
                    <li><i class='bx bx-check-circle'></i> Profesionales certificadas</li>
                    <li><i class='bx bx-check-circle'></i> Productos de alta gama</li>
                    <li><i class='bx bx-check-circle'></i> Ambiente relajante e higiénico</li>
                    <li><i class='bx bx-check-circle'></i> Atención 100% personalizada</li>
                </ul>
            </div>
            <div class="about-image">
                <!-- Un placeholder elegante, el frontend se encargará del CSS para mostrarlo bonito -->
                <div class="image-placeholder">
                    <i class='bx bx-spa'></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section">
    <div class="container text-center">
        <h2>¿Lista para tu transformación?</h2>
        <p>Agenda tu cita hoy mismo y déjate consentir por nuestras expertas.</p>
        <a href="<?= BASE_URL ?>/auth/login" class="btn btn-primary btn-lg mt-3">Reserva Ahora</a>
    </div>
</section>
