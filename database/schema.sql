-- ============================================================
-- GlamStudio - Esquema de Base de Datos
-- Base de datos relacional normalizada en 3FN
-- Motor: MySQL (XAMPP) | Charset: utf8mb4
-- ============================================================

-- Crear la base de datos si no existe
CREATE DATABASE IF NOT EXISTS glamstudio_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE glamstudio_db;

-- ============================================================
-- TABLA 1: roles
-- Almacena los roles de control de acceso (JWT / Permisos).
-- Roles base: Admin, Cliente, Empleado (Esteticista)
-- ============================================================
CREATE TABLE IF NOT EXISTS roles (
    id_rol          INT             AUTO_INCREMENT PRIMARY KEY,
    nombre_rol      VARCHAR(50)     NOT NULL UNIQUE,
    descripcion     VARCHAR(255)    DEFAULT NULL,
    fecha_creacion  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA 2: usuarios
-- Registra administradores, clientes y personal del salón.
-- ============================================================
CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario      INT             AUTO_INCREMENT PRIMARY KEY,
    id_rol          INT             NOT NULL,
    nombre          VARCHAR(100)    NOT NULL,
    apellido        VARCHAR(100)    NOT NULL,
    email           VARCHAR(150)    NOT NULL UNIQUE,
    telefono        VARCHAR(20)     DEFAULT NULL,
    password_hash   VARCHAR(255)    NOT NULL,
    estado          ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
    fecha_registro  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Clave foránea hacia roles
    CONSTRAINT fk_usuarios_rol
        FOREIGN KEY (id_rol) REFERENCES roles(id_rol)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    -- Índices para búsquedas frecuentes (normalización 3FN)
    INDEX idx_usuarios_email (email),
    INDEX idx_usuarios_rol (id_rol),
    INDEX idx_usuarios_estado (estado),
    INDEX idx_usuarios_nombre_apellido (nombre, apellido)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA 3: categorias_servicios
-- Organiza los 4 bloques principales de servicios.
-- ============================================================
CREATE TABLE IF NOT EXISTS categorias_servicios (
    id_categoria        INT             AUTO_INCREMENT PRIMARY KEY,
    nombre_categoria    VARCHAR(100)    NOT NULL UNIQUE,
    descripcion         TEXT            DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA 4: servicios
-- Oferta específica dentro de cada categoría.
-- Incluye imagen, precio (consulta GET) y duración.
-- ============================================================
CREATE TABLE IF NOT EXISTS servicios (
    id_servicio         INT             AUTO_INCREMENT PRIMARY KEY,
    id_categoria        INT             NOT NULL,
    nombre_servicio     VARCHAR(150)    NOT NULL,
    descripcion         TEXT            DEFAULT NULL,
    precio              DECIMAL(10, 2)  NOT NULL,
    duracion_minutos    INT             NOT NULL,
    imagen_url          VARCHAR(255)    DEFAULT NULL,
    estado              ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',

    -- Clave foránea hacia categorias_servicios
    CONSTRAINT fk_servicios_categoria
        FOREIGN KEY (id_categoria) REFERENCES categorias_servicios(id_categoria)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    -- Índices para búsquedas y filtros
    INDEX idx_servicios_categoria (id_categoria),
    INDEX idx_servicios_estado (estado),
    INDEX idx_servicios_nombre (nombre_servicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA 5: horarios_estetica
-- Días y rangos de atención del salón.
-- ============================================================
CREATE TABLE IF NOT EXISTS horarios_estetica (
    id_horario      INT             AUTO_INCREMENT PRIMARY KEY,
    dia_semana      ENUM('Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo')
                                    NOT NULL,
    hora_apertura   TIME            NOT NULL,
    hora_cierre     TIME            NOT NULL,
    estado          ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',

    -- Un solo registro por día de la semana
    UNIQUE INDEX idx_horario_dia (dia_semana)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA 6: bloqueos_calendario
-- Permite al administrador inhabilitar fechas u horas específicas.
-- ============================================================
CREATE TABLE IF NOT EXISTS bloqueos_calendario (
    id_bloqueo          INT             AUTO_INCREMENT PRIMARY KEY,
    id_usuario_bloqueo  INT             NOT NULL,
    fecha_inicio        DATETIME        NOT NULL,
    fecha_fin           DATETIME        NOT NULL,
    motivo              VARCHAR(255)    DEFAULT NULL,

    -- Clave foránea: usuario que creó el bloqueo
    CONSTRAINT fk_bloqueos_usuario
        FOREIGN KEY (id_usuario_bloqueo) REFERENCES usuarios(id_usuario)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    -- Índice para consultas de rango de fechas
    INDEX idx_bloqueos_fechas (fecha_inicio, fecha_fin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA 7: reservas
-- Entidad principal para la gestión y agendamiento de citas.
-- Incluye id_esteticista para soporte multi-empleado.
-- ============================================================
CREATE TABLE IF NOT EXISTS reservas (
    id_reserva      INT             AUTO_INCREMENT PRIMARY KEY,
    id_cliente      INT             NOT NULL,
    id_servicio     INT             NOT NULL,
    id_esteticista  INT             NOT NULL,
    fecha_reserva   DATE            NOT NULL,
    hora_inicio     TIME            NOT NULL,
    hora_fin        TIME            NOT NULL,
    estado_actual   ENUM('Pendiente', 'Confirmada', 'En proceso', 'Finalizada', 'Cancelada')
                                    NOT NULL DEFAULT 'Pendiente',
    monto_total     DECIMAL(10, 2)  NOT NULL,
    notas           TEXT            DEFAULT NULL,
    fecha_creacion  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Claves foráneas
    CONSTRAINT fk_reservas_cliente
        FOREIGN KEY (id_cliente) REFERENCES usuarios(id_usuario)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_reservas_servicio
        FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_reservas_esteticista
        FOREIGN KEY (id_esteticista) REFERENCES usuarios(id_usuario)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    -- Índices para consultas en tiempo real y reportes
    INDEX idx_reservas_cliente (id_cliente),
    INDEX idx_reservas_servicio (id_servicio),
    INDEX idx_reservas_esteticista (id_esteticista),
    INDEX idx_reservas_fecha (fecha_reserva),
    INDEX idx_reservas_estado (estado_actual),
    INDEX idx_reservas_fecha_hora (fecha_reserva, hora_inicio, hora_fin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA 8: historial_estados
-- Trazabilidad de cada cambio de estado en una reserva.
-- ============================================================
CREATE TABLE IF NOT EXISTS historial_estados (
    id_historial        INT             AUTO_INCREMENT PRIMARY KEY,
    id_reserva          INT             NOT NULL,
    id_usuario_cambio   INT             NOT NULL,
    estado_anterior     VARCHAR(50)     NOT NULL,
    estado_nuevo        VARCHAR(50)     NOT NULL,
    fecha_cambio        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    comentarios         TEXT            DEFAULT NULL,

    -- Claves foráneas
    CONSTRAINT fk_historial_reserva
        FOREIGN KEY (id_reserva) REFERENCES reservas(id_reserva)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_historial_usuario
        FOREIGN KEY (id_usuario_cambio) REFERENCES usuarios(id_usuario)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    -- Índice para consultar historial de una reserva
    INDEX idx_historial_reserva (id_reserva),
    INDEX idx_historial_fecha (fecha_cambio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA 9: logs_auditoria
-- Registro obligatorio de cada acción realizada en el sistema.
-- ============================================================
CREATE TABLE IF NOT EXISTS logs_auditoria (
    id_log                  INT             AUTO_INCREMENT PRIMARY KEY,
    id_usuario              INT             DEFAULT NULL,
    accion                  VARCHAR(100)    NOT NULL,
    tabla_afectada          VARCHAR(50)     DEFAULT NULL,
    id_registro_afectado    INT             DEFAULT NULL,
    detalles_json           TEXT            DEFAULT NULL,
    ip_origen               VARCHAR(45)     DEFAULT NULL,
    fecha_evento            DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Clave foránea: puede ser NULL para acciones de sistema
    CONSTRAINT fk_logs_usuario
        FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
        ON UPDATE CASCADE
        ON DELETE SET NULL,

    -- Índices para filtros del visor de auditoría
    INDEX idx_logs_usuario (id_usuario),
    INDEX idx_logs_accion (accion),
    INDEX idx_logs_tabla (tabla_afectada),
    INDEX idx_logs_fecha (fecha_evento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA 10: empleados_servicios (NUEVA)
-- Relación N:M entre empleados y servicios que pueden realizar.
-- Permite asignar qué servicios ofrece cada esteticista.
-- ============================================================
CREATE TABLE IF NOT EXISTS empleados_servicios (
    id_empleado_servicio    INT     AUTO_INCREMENT PRIMARY KEY,
    id_usuario              INT     NOT NULL,
    id_servicio             INT     NOT NULL,

    -- Claves foráneas
    CONSTRAINT fk_empserv_usuario
        FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_empserv_servicio
        FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    -- Evitar duplicados: un empleado no puede tener el mismo servicio dos veces
    UNIQUE INDEX idx_empleado_servicio_unico (id_usuario, id_servicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
