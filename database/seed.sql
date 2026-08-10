-- ============================================================
-- GlamStudio - Datos Iniciales (Seed)
-- 
-- Inserta: 3 roles, 1 admin, 4 categorías, ~31 servicios,
-- horarios de atención Lun-Sáb 8am-6pm, y asigna al admin
-- todos los servicios como esteticista por defecto.
-- ============================================================

USE glamstudio_db;

-- ============================================================
-- ROLES (3 roles base)
-- ============================================================
INSERT INTO roles (nombre_rol, descripcion) VALUES
('Admin', 'Administrador del sistema con acceso completo: CRUD, reportes, logs, gestión de usuarios y servicios'),
('Cliente', 'Usuario registrado que puede reservar citas, ver servicios y gestionar sus reservas'),
('Empleado', 'Esteticista del salón que puede ver su agenda y gestionar el estado de sus citas asignadas');

-- ============================================================
-- USUARIO ADMINISTRADOR POR DEFECTO
-- Contraseña: Admin123! (hash generado con password_hash PHP)
-- En producción, cambiar esta contraseña inmediatamente
-- ============================================================
INSERT INTO usuarios (id_rol, nombre, apellido, email, telefono, password_hash, estado) VALUES
(1, 'Administrador', 'GlamStudio', 'admin@glamstudio.com', '3001234567',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Activo');
-- Nota: El hash anterior corresponde a 'password'. Se debe cambiar al configurar el sistema.

-- ============================================================
-- CATEGORÍAS DE SERVICIOS (4 categorías principales)
-- ============================================================
INSERT INTO categorias_servicios (nombre_categoria, descripcion) VALUES
('Tratamiento de Cejas',
 'Servicios especializados para el diseño, definición y embellecimiento de cejas. Incluye técnicas como micropigmentación, laminado y depilación con hilo.'),

('Tratamiento de Pestañas',
 'Servicios para realzar y embellecer tus pestañas. Desde extensiones clásicas hasta volumen ruso, lifting y tinte profesional.'),

('Tratamiento de Manos y Pies',
 'Cuidado integral para tus manos y pies. Manicure, pedicure, uñas acrílicas, gel, spa y diseños personalizados.'),

('Depilación Facial y Corporal',
 'Eliminación profesional de vello no deseado con técnicas suaves y efectivas. Depilación con hilo para rostro y cera para cuerpo.');

-- ============================================================
-- SERVICIOS - Categoría 1: Tratamiento de Cejas (7 servicios)
-- ============================================================
INSERT INTO servicios (id_categoria, nombre_servicio, descripcion, precio, duracion_minutos, imagen_url, estado) VALUES
(1, 'Micropigmentación de cejas',
 'Técnica semipermanente que implanta pigmento en la piel para definir, rellenar y dar forma a las cejas. Resultados naturales que duran hasta 2 años.',
 180000.00, 120, 'img/cejas/micropigmentacion.webp', 'Activo'),

(1, 'Laminado de cejas',
 'Tratamiento que alisa y redirige el vello de las cejas para lograr un efecto peinado, uniforme y con mayor volumen visual. Duración de 6-8 semanas.',
 80000.00, 45, 'img/cejas/laminado.webp', 'Activo'),

(1, 'Diseño de cejas',
 'Diseño personalizado según la morfología de tu rostro. Se define la forma ideal, se depilan los excesos y se perfila con precisión.',
 35000.00, 30, 'img/cejas/diseno.webp', 'Activo'),

(1, 'Depilación de cejas con hilo',
 'Técnica milenaria que utiliza hilo de algodón para eliminar el vello con máxima precisión. Ideal para pieles sensibles.',
 25000.00, 20, 'img/cejas/depilacion_hilo.webp', 'Activo'),

(1, 'Sombreado de cejas',
 'Técnica de micropigmentación que crea un efecto de sombra degradada, logrando cejas con apariencia maquillada natural y suave.',
 150000.00, 90, 'img/cejas/sombreado.webp', 'Activo'),

(1, 'Mapa de cejas',
 'Estudio detallado de la simetría facial para determinar la forma, grosor y arco ideales de tus cejas antes de cualquier procedimiento.',
 40000.00, 30, 'img/cejas/mapa.webp', 'Activo'),

(1, 'Cejas Ultra Natural',
 'Técnica pelo a pelo de alta definición que simula vellos reales con trazos ultrafinos. El resultado más natural en micropigmentación.',
 160000.00, 100, 'img/cejas/ultra_natural.webp', 'Activo');

-- ============================================================
-- SERVICIOS - Categoría 2: Tratamiento de Pestañas (7 servicios)
-- ============================================================
INSERT INTO servicios (id_categoria, nombre_servicio, descripcion, precio, duracion_minutos, imagen_url, estado) VALUES
(2, 'Extensiones de pestañas clásicas (1D)',
 'Se adhiere una extensión de fibra sintética por cada pestaña natural. Efecto elegante y natural, similar al de una máscara de pestañas.',
 90000.00, 90, 'img/pestanas/clasicas.webp', 'Activo'),

(2, 'Extensiones volumen ruso (2D-5D)',
 'Abanicos de 2 a 5 extensiones ultrafinas por pestaña natural. Máximo volumen y densidad para una mirada impactante.',
 130000.00, 120, 'img/pestanas/volumen_ruso.webp', 'Activo'),

(2, 'Extensiones híbridas',
 'Combinación de técnica clásica y volumen ruso para un look texturizado y multidimensional. Lo mejor de ambos mundos.',
 110000.00, 100, 'img/pestanas/hibridas.webp', 'Activo'),

(2, 'Realce / Lifting de pestañas',
 'Curva y eleva tus pestañas naturales desde la raíz usando moldes de silicona. Efecto de ojos más abiertos sin extensiones. Dura 6-8 semanas.',
 70000.00, 60, 'img/pestanas/lifting.webp', 'Activo'),

(2, 'Tinte de pestañas',
 'Oscurece tus pestañas naturales con un tinte profesional seguro para la zona ocular. Ideal para pestañas claras o poco visibles.',
 35000.00, 30, 'img/pestanas/tinte.webp', 'Activo'),

(2, 'Lifting + Tinte combo',
 'Tratamiento combinado de lifting y tinte para el máximo impacto natural. Pestañas curvadas, elevadas y con color intenso.',
 90000.00, 75, 'img/pestanas/lifting_tinte.webp', 'Activo'),

(2, 'Relleno de extensiones',
 'Mantenimiento de tus extensiones de pestañas. Se rellenan los espacios donde las pestañas naturales se han renovado. Recomendado cada 15-20 días.',
 60000.00, 60, 'img/pestanas/relleno.webp', 'Activo');

-- ============================================================
-- SERVICIOS - Categoría 3: Tratamiento de Manos y Pies (11 servicios)
-- ============================================================
INSERT INTO servicios (id_categoria, nombre_servicio, descripcion, precio, duracion_minutos, imagen_url, estado) VALUES
(3, 'Press On Nails',
 'Uñas prediseñadas adhesivas de alta calidad. Aplicación rápida, variedad de diseños y remoción sencilla sin dañar la uña natural.',
 45000.00, 30, 'img/manos-pies/press_on.webp', 'Activo'),

(3, 'Beauty Nails manos y pies',
 'Servicio integral de embellecimiento para manos y pies: limpieza, hidratación, esmaltado y acabado profesional.',
 70000.00, 60, 'img/manos-pies/beauty_nails.webp', 'Activo'),

(3, 'Spa para tus manos y pies',
 'Experiencia premium de relajación: exfoliación, mascarilla hidratante, masaje relajante, baño de parafina y esmaltado.',
 85000.00, 75, 'img/manos-pies/spa.webp', 'Activo'),

(3, 'Manicure/Pedicure choco café',
 'Tratamiento exclusivo con extractos de chocolate y café. Hidrata, nutre y rejuvenece la piel mientras disfrutas de aromas deliciosos.',
 65000.00, 60, 'img/manos-pies/choco_cafe.webp', 'Activo'),

(3, 'Manicure/Pedicure semi permanente',
 'Esmaltado de larga duración (hasta 3 semanas) con gel semipermanente. Secado bajo lámpara LED con brillo impecable.',
 55000.00, 50, 'img/manos-pies/semi_permanente.webp', 'Activo'),

(3, 'Uñas acrílicas',
 'Extensiones esculpidas con polvo y líquido acrílico. Máxima resistencia y longitud personalizada. Ideal para quienes desean uñas largas y duraderas.',
 90000.00, 90, 'img/manos-pies/acrilicas.webp', 'Activo'),

(3, 'Tech Gel',
 'Sistema de uñas en gel que combina flexibilidad y resistencia. Más ligero que el acrílico con acabado natural brillante.',
 80000.00, 75, 'img/manos-pies/tech_gel.webp', 'Activo'),

(3, 'Manicure Polish',
 'Manicure clásica con esmaltado tradicional: corte, limado, cutícula y aplicación de esmalte con acabado profesional.',
 35000.00, 30, 'img/manos-pies/polish.webp', 'Activo'),

(3, 'Dipping Powder Nails',
 'Técnica de inmersión en polvo acrílico de colores. Sin necesidad de lámpara UV. Más duradero que el esmalte tradicional y menos agresivo.',
 75000.00, 60, 'img/manos-pies/dipping.webp', 'Activo'),

(3, 'Rubber Base / Baño en acrílico',
 'Recubrimiento protector para fortalecer la uña natural. Aporta grosor y resistencia sin necesidad de extensiones.',
 60000.00, 50, 'img/manos-pies/rubber_base.webp', 'Activo'),

(3, 'Nail Art (diseño personalizado)',
 'Diseños artísticos personalizados sobre tus uñas: mano alzada, stamping, degradados, cristales, foil y acabados cromados.',
 25000.00, 20, 'img/manos-pies/nail_art.webp', 'Activo');

-- ============================================================
-- SERVICIOS - Categoría 4: Depilación Facial y Corporal (6 servicios)
-- ============================================================
INSERT INTO servicios (id_categoria, nombre_servicio, descripcion, precio, duracion_minutos, imagen_url, estado) VALUES
(4, 'Depilación facial con hilo (bigote)',
 'Eliminación precisa del vello del labio superior con técnica de hilo. Piel más suave y uniforme sin irritaciones.',
 15000.00, 15, 'img/depilacion/hilo_bigote.webp', 'Activo'),

(4, 'Depilación facial con hilo (barbilla)',
 'Depilación con hilo de la zona de la barbilla y mentón. Técnica natural, no agresiva e ideal para pieles sensibles.',
 15000.00, 15, 'img/depilacion/hilo_barbilla.webp', 'Activo'),

(4, 'Depilación facial con hilo (facial completa)',
 'Tratamiento completo de depilación facial con hilo: bigote, barbilla, mejillas y frente. Piel limpia y tersa.',
 35000.00, 30, 'img/depilacion/hilo_facial.webp', 'Activo'),

(4, 'Depilación con cera (piernas completas)',
 'Depilación con cera caliente de ambas piernas completas. Olvídate de las cuchillas. Piel suave por semanas.',
 50000.00, 45, 'img/depilacion/cera_piernas.webp', 'Activo'),

(4, 'Depilación con cera (axilas)',
 'Depilación rápida y efectiva de axilas con cera caliente. Resultados limpios y duraderos.',
 20000.00, 15, 'img/depilacion/cera_axilas.webp', 'Activo'),

(4, 'Depilación con cera (bikini/brazos)',
 'Depilación con cera de zona bikini o brazos completos. Técnica profesional con productos suaves para pieles sensibles.',
 35000.00, 30, 'img/depilacion/cera_bikini.webp', 'Activo');

-- ============================================================
-- HORARIOS DE ATENCIÓN (Lunes a Sábado, 8:00 AM - 6:00 PM)
-- ============================================================
INSERT INTO horarios_estetica (dia_semana, hora_apertura, hora_cierre, estado) VALUES
('Lunes',     '08:00:00', '18:00:00', 'Activo'),
('Martes',    '08:00:00', '18:00:00', 'Activo'),
('Miercoles', '08:00:00', '18:00:00', 'Activo'),
('Jueves',    '08:00:00', '18:00:00', 'Activo'),
('Viernes',   '08:00:00', '18:00:00', 'Activo'),
('Sabado',    '08:00:00', '18:00:00', 'Activo'),
('Domingo',   '08:00:00', '18:00:00', 'Inactivo');

-- ============================================================
-- ASIGNAR TODOS LOS SERVICIOS AL ADMINISTRADOR
-- (Actúa como esteticista por defecto en salones pequeños)
-- ============================================================
INSERT INTO empleados_servicios (id_usuario, id_servicio)
SELECT 1, id_servicio FROM servicios;
