-- ============================================================
-- GlamStudio - Triggers de Base de Datos
-- 
-- 1. trg_calcular_hora_fin: Calcula hora_fin automáticamente
-- 2. trg_validar_solapamiento_reserva: Previene solapamientos
-- 3. trg_historial_estado_reserva: Registra cambios de estado
-- ============================================================

USE glamstudio_db;

-- ============================================================
-- TRIGGER 1: trg_calcular_hora_fin
-- BEFORE INSERT en reservas
-- 
-- Calcula automáticamente hora_fin = hora_inicio + duración
-- del servicio seleccionado. También asigna el monto_total
-- con el precio actual del servicio.
-- ============================================================
DELIMITER //

CREATE TRIGGER trg_calcular_hora_fin
BEFORE INSERT ON reservas
FOR EACH ROW
BEGIN
    DECLARE v_duracion INT;
    DECLARE v_precio DECIMAL(10, 2);

    -- Obtener la duración y precio del servicio
    SELECT duracion_minutos, precio
    INTO v_duracion, v_precio
    FROM servicios
    WHERE id_servicio = NEW.id_servicio;

    -- Calcular hora_fin sumando la duración en minutos a hora_inicio
    SET NEW.hora_fin = ADDTIME(NEW.hora_inicio, SEC_TO_TIME(v_duracion * 60));

    -- Asignar el monto total con el precio del servicio
    IF NEW.monto_total IS NULL OR NEW.monto_total = 0 THEN
        SET NEW.monto_total = v_precio;
    END IF;
END //

DELIMITER ;

-- ============================================================
-- TRIGGER 2: trg_validar_solapamiento_reserva
-- BEFORE INSERT en reservas
-- 
-- Valida 4 condiciones antes de permitir la inserción:
-- a) El cliente no tiene otra reserva activa que solape
-- b) La esteticista no tiene otra cita activa que solape
-- c) El horario está dentro del rango de atención del salón
-- d) No existe un bloqueo de calendario en esa fecha/hora
-- 
-- Si falla cualquier validación → SIGNAL SQLSTATE '45000'
-- ============================================================
DELIMITER //

CREATE TRIGGER trg_validar_solapamiento_reserva
BEFORE INSERT ON reservas
FOR EACH ROW
BEGIN
    DECLARE v_conflicto_cliente INT DEFAULT 0;
    DECLARE v_conflicto_esteticista INT DEFAULT 0;
    DECLARE v_hora_apertura TIME;
    DECLARE v_hora_cierre TIME;
    DECLARE v_horario_activo INT DEFAULT 0;
    DECLARE v_bloqueo INT DEFAULT 0;
    DECLARE v_duracion INT;
    DECLARE v_hora_fin_calculada TIME;
    DECLARE v_dia_semana VARCHAR(10);

    -- Calcular hora_fin para las validaciones
    SELECT duracion_minutos INTO v_duracion
    FROM servicios
    WHERE id_servicio = NEW.id_servicio;

    SET v_hora_fin_calculada = ADDTIME(NEW.hora_inicio, SEC_TO_TIME(v_duracion * 60));

    -- ── Validación A: Solapamiento por CLIENTE ─────────────
    -- El mismo cliente no puede tener otra reserva activa
    -- (no cancelada) que solape con el nuevo horario
    SELECT COUNT(*) INTO v_conflicto_cliente
    FROM reservas
    WHERE id_cliente = NEW.id_cliente
      AND fecha_reserva = NEW.fecha_reserva
      AND estado_actual NOT IN ('Cancelada', 'Finalizada')
      AND (
          (NEW.hora_inicio >= hora_inicio AND NEW.hora_inicio < hora_fin)
          OR (v_hora_fin_calculada > hora_inicio AND v_hora_fin_calculada <= hora_fin)
          OR (NEW.hora_inicio <= hora_inicio AND v_hora_fin_calculada >= hora_fin)
      );

    IF v_conflicto_cliente > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'CONFLICTO_CLIENTE: Ya tienes una reserva activa en este horario. Cancela la reserva existente antes de agendar una nueva.';
    END IF;

    -- ── Validación B: Solapamiento por ESTETICISTA ─────────
    -- La esteticista asignada no puede tener otra cita activa
    -- que solape con el nuevo horario
    SELECT COUNT(*) INTO v_conflicto_esteticista
    FROM reservas
    WHERE id_esteticista = NEW.id_esteticista
      AND fecha_reserva = NEW.fecha_reserva
      AND estado_actual NOT IN ('Cancelada', 'Finalizada')
      AND (
          (NEW.hora_inicio >= hora_inicio AND NEW.hora_inicio < hora_fin)
          OR (v_hora_fin_calculada > hora_inicio AND v_hora_fin_calculada <= hora_fin)
          OR (NEW.hora_inicio <= hora_inicio AND v_hora_fin_calculada >= hora_fin)
      );

    IF v_conflicto_esteticista > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'CONFLICTO_ESTETICISTA: La esteticista seleccionada ya tiene una cita en este horario. Por favor elige otro horario o esteticista.';
    END IF;

    -- ── Validación C: Horario dentro del rango de atención ──
    -- Convertir el día de la semana de la fecha a nombre en español
    SET v_dia_semana = CASE DAYOFWEEK(NEW.fecha_reserva)
        WHEN 1 THEN 'Domingo'
        WHEN 2 THEN 'Lunes'
        WHEN 3 THEN 'Martes'
        WHEN 4 THEN 'Miercoles'
        WHEN 5 THEN 'Jueves'
        WHEN 6 THEN 'Viernes'
        WHEN 7 THEN 'Sabado'
    END;

    -- Verificar si el salón atiende ese día y obtener horario
    SELECT COUNT(*), MIN(hora_apertura), MAX(hora_cierre)
    INTO v_horario_activo, v_hora_apertura, v_hora_cierre
    FROM horarios_estetica
    WHERE dia_semana = v_dia_semana
      AND estado = 'Activo';

    IF v_horario_activo = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'FUERA_DE_HORARIO: El salon no atiende el dia seleccionado.';
    END IF;

    IF NEW.hora_inicio < v_hora_apertura OR v_hora_fin_calculada > v_hora_cierre THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'FUERA_DE_HORARIO: La cita esta fuera del horario de atencion del salon.';
    END IF;

    -- ── Validación D: No hay bloqueo de calendario ──────────
    SELECT COUNT(*) INTO v_bloqueo
    FROM bloqueos_calendario
    WHERE (
        (CONCAT(NEW.fecha_reserva, ' ', NEW.hora_inicio) >= fecha_inicio
         AND CONCAT(NEW.fecha_reserva, ' ', NEW.hora_inicio) < fecha_fin)
        OR (CONCAT(NEW.fecha_reserva, ' ', v_hora_fin_calculada) > fecha_inicio
            AND CONCAT(NEW.fecha_reserva, ' ', v_hora_fin_calculada) <= fecha_fin)
        OR (CONCAT(NEW.fecha_reserva, ' ', NEW.hora_inicio) <= fecha_inicio
            AND CONCAT(NEW.fecha_reserva, ' ', v_hora_fin_calculada) >= fecha_fin)
    );

    IF v_bloqueo > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'HORARIO_BLOQUEADO: Este horario ha sido bloqueado por el administrador. Por favor elige otro horario.';
    END IF;

END //

DELIMITER ;

-- ============================================================
-- TRIGGER 3: trg_historial_estado_reserva
-- AFTER UPDATE en reservas
-- 
-- Si el campo estado_actual cambió, inserta automáticamente
-- un registro en historial_estados para trazabilidad.
-- ============================================================
DELIMITER //

CREATE TRIGGER trg_historial_estado_reserva
AFTER UPDATE ON reservas
FOR EACH ROW
BEGIN
    -- Solo registrar si el estado realmente cambió
    IF OLD.estado_actual != NEW.estado_actual THEN
        INSERT INTO historial_estados (
            id_reserva,
            id_usuario_cambio,
            estado_anterior,
            estado_nuevo,
            fecha_cambio,
            comentarios
        ) VALUES (
            NEW.id_reserva,
            NEW.id_cliente, -- Por defecto se asigna el cliente; el controlador puede sobreescribir
            OLD.estado_actual,
            NEW.estado_actual,
            NOW(),
            CONCAT('Cambio de estado: ', OLD.estado_actual, ' -> ', NEW.estado_actual)
        );
    END IF;
END //

DELIMITER ;
