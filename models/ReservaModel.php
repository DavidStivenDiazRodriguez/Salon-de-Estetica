<?php
/**
 * GlamStudio - Modelo de Reservas
 * 
 * CRUD para la tabla `reservas`.
 * Entidad principal para gestión y agendamiento de citas.
 * Los triggers validan solapamientos y calculan hora_fin.
 */

class ReservaModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene todas las reservas con datos de cliente, servicio y esteticista.
     * @param array $filters Filtros opcionales (estado, fecha, id_cliente, id_esteticista)
     * @return array
     */
    public function getAll($filters = [])
    {
        $sql = "SELECT r.*, 
                       s.nombre_servicio, s.precio AS precio_servicio, s.duracion_minutos,
                       cs.nombre_categoria,
                       CONCAT(uc.nombre, ' ', uc.apellido) AS nombre_cliente,
                       uc.email AS email_cliente, uc.telefono AS telefono_cliente,
                       CONCAT(ue.nombre, ' ', ue.apellido) AS nombre_esteticista
                FROM reservas r
                INNER JOIN servicios s ON r.id_servicio = s.id_servicio
                INNER JOIN categorias_servicios cs ON s.id_categoria = cs.id_categoria
                INNER JOIN usuarios uc ON r.id_cliente = uc.id_usuario
                INNER JOIN usuarios ue ON r.id_esteticista = ue.id_usuario";

        $conditions = [];
        $params = [];

        if (!empty($filters['estado'])) {
            $conditions[] = "r.estado_actual = :estado";
            $params[':estado'] = $filters['estado'];
        }
        if (!empty($filters['fecha'])) {
            $conditions[] = "r.fecha_reserva = :fecha";
            $params[':fecha'] = $filters['fecha'];
        }
        if (!empty($filters['fecha_desde'])) {
            $conditions[] = "r.fecha_reserva >= :fecha_desde";
            $params[':fecha_desde'] = $filters['fecha_desde'];
        }
        if (!empty($filters['fecha_hasta'])) {
            $conditions[] = "r.fecha_reserva <= :fecha_hasta";
            $params[':fecha_hasta'] = $filters['fecha_hasta'];
        }
        if (!empty($filters['id_cliente'])) {
            $conditions[] = "r.id_cliente = :id_cliente";
            $params[':id_cliente'] = $filters['id_cliente'];
        }
        if (!empty($filters['id_esteticista'])) {
            $conditions[] = "r.id_esteticista = :id_esteticista";
            $params[':id_esteticista'] = $filters['id_esteticista'];
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        $sql .= " ORDER BY r.fecha_reserva ASC, r.hora_inicio ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene una reserva por su ID con datos completos.
     * @param int $id
     * @return array|false
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT r.*, 
                   s.nombre_servicio, s.precio AS precio_servicio, s.duracion_minutos, s.imagen_url,
                   cs.nombre_categoria,
                   CONCAT(uc.nombre, ' ', uc.apellido) AS nombre_cliente,
                   uc.email AS email_cliente, uc.telefono AS telefono_cliente,
                   CONCAT(ue.nombre, ' ', ue.apellido) AS nombre_esteticista
            FROM reservas r
            INNER JOIN servicios s ON r.id_servicio = s.id_servicio
            INNER JOIN categorias_servicios cs ON s.id_categoria = cs.id_categoria
            INNER JOIN usuarios uc ON r.id_cliente = uc.id_usuario
            INNER JOIN usuarios ue ON r.id_esteticista = ue.id_usuario
            WHERE r.id_reserva = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crea una nueva reserva.
     * El trigger trg_calcular_hora_fin calculará hora_fin automáticamente.
     * El trigger trg_validar_solapamiento_reserva validará conflictos.
     * 
     * @param array $data Datos de la reserva
     * @return int ID de la reserva creada
     * @throws PDOException Si el trigger detecta un solapamiento
     */
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO reservas (id_cliente, id_servicio, id_esteticista, fecha_reserva, hora_inicio, hora_fin, estado_actual, monto_total, notas)
            VALUES (:id_cliente, :id_servicio, :id_esteticista, :fecha_reserva, :hora_inicio, '00:00:00', :estado, :monto, :notas)
        ");
        $stmt->execute([
            ':id_cliente'     => $data['id_cliente'],
            ':id_servicio'    => $data['id_servicio'],
            ':id_esteticista' => $data['id_esteticista'],
            ':fecha_reserva'  => $data['fecha_reserva'],
            ':hora_inicio'    => $data['hora_inicio'],
            ':estado'         => $data['estado_actual'] ?? 'Pendiente',
            ':monto'          => $data['monto_total'] ?? 0,
            ':notas'          => $data['notas'] ?? null,
        ]);
        return $this->db->lastInsertId();
    }

    /**
     * Actualiza el estado de una reserva.
     * El trigger trg_historial_estado_reserva registrará el cambio.
     * 
     * @param int    $id          ID de la reserva
     * @param string $nuevoEstado Nuevo estado
     * @return bool
     */
    public function updateStatus($id, $nuevoEstado)
    {
        $stmt = $this->db->prepare("
            UPDATE reservas SET estado_actual = :estado WHERE id_reserva = :id
        ");
        return $stmt->execute([':id' => $id, ':estado' => $nuevoEstado]);
    }

    /**
     * Cancela una reserva (cambia estado a 'Cancelada').
     * @param int $id ID de la reserva
     * @return bool
     */
    public function cancel($id)
    {
        return $this->updateStatus($id, 'Cancelada');
    }

    /**
     * Obtiene reservas de un cliente específico.
     * @param int $idCliente
     * @return array
     */
    public function getByClient($idCliente)
    {
        return $this->getAll(['id_cliente' => $idCliente]);
    }

    /**
     * Obtiene reservas de una esteticista específica.
     * @param int $idEsteticista
     * @return array
     */
    public function getByEstheticist($idEsteticista)
    {
        return $this->getAll(['id_esteticista' => $idEsteticista]);
    }

    /**
     * Obtiene reservas de una fecha específica (para vista de calendario).
     * @param string $fecha Fecha en formato Y-m-d
     * @return array
     */
    public function getByDate($fecha)
    {
        return $this->getAll(['fecha' => $fecha]);
    }

    /**
     * Obtiene reservas de un rango de fechas (para calendario semanal).
     * @param string $fechaDesde
     * @param string $fechaHasta
     * @return array
     */
    public function getByDateRange($fechaDesde, $fechaHasta)
    {
        return $this->getAll([
            'fecha_desde' => $fechaDesde,
            'fecha_hasta' => $fechaHasta,
        ]);
    }

    /**
     * Obtiene los slots horarios ocupados para una fecha y esteticista.
     * Usado para mostrar disponibilidad en tiempo real.
     * 
     * @param string $fecha         Fecha en formato Y-m-d
     * @param int    $idEsteticista ID de la esteticista
     * @return array Slots ocupados con hora_inicio y hora_fin
     */
    public function getOccupiedSlots($fecha, $idEsteticista)
    {
        $stmt = $this->db->prepare("
            SELECT hora_inicio, hora_fin, estado_actual, id_servicio
            FROM reservas
            WHERE fecha_reserva = :fecha 
              AND id_esteticista = :id_est
              AND estado_actual NOT IN ('Cancelada', 'Finalizada')
            ORDER BY hora_inicio ASC
        ");
        $stmt->execute([':fecha' => $fecha, ':id_est' => $idEsteticista]);
        return $stmt->fetchAll();
    }

    /**
     * Cuenta reservas con filtros opcionales.
     * @param array $filters
     * @return int
     */
    public function count($filters = [])
    {
        $sql = "SELECT COUNT(*) FROM reservas r";
        $conditions = [];
        $params = [];

        if (!empty($filters['estado'])) {
            $conditions[] = "r.estado_actual = :estado";
            $params[':estado'] = $filters['estado'];
        }
        if (!empty($filters['fecha'])) {
            $conditions[] = "r.fecha_reserva = :fecha";
            $params[':fecha'] = $filters['fecha'];
        }
        if (!empty($filters['fecha_desde'])) {
            $conditions[] = "r.fecha_reserva >= :fecha_desde";
            $params[':fecha_desde'] = $filters['fecha_desde'];
        }
        if (!empty($filters['fecha_hasta'])) {
            $conditions[] = "r.fecha_reserva <= :fecha_hasta";
            $params[':fecha_hasta'] = $filters['fecha_hasta'];
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Obtiene ingresos totales en un rango de fechas.
     * @param string $fechaDesde
     * @param string $fechaHasta
     * @return float
     */
    public function getTotalRevenue($fechaDesde, $fechaHasta)
    {
        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(monto_total), 0) 
            FROM reservas 
            WHERE fecha_reserva BETWEEN :desde AND :hasta
              AND estado_actual IN ('Confirmada', 'En proceso', 'Finalizada')
        ");
        $stmt->execute([':desde' => $fechaDesde, ':hasta' => $fechaHasta]);
        return (float) $stmt->fetchColumn();
    }

    /**
     * Obtiene los servicios más populares (para reportes).
     * @param int $limit Cantidad de servicios a obtener
     * @return array
     */
    public function getPopularServices($limit = 5)
    {
        $stmt = $this->db->prepare("
            SELECT s.nombre_servicio, cs.nombre_categoria, COUNT(r.id_reserva) AS total_reservas,
                   SUM(r.monto_total) AS ingresos_totales
            FROM reservas r
            INNER JOIN servicios s ON r.id_servicio = s.id_servicio
            INNER JOIN categorias_servicios cs ON s.id_categoria = cs.id_categoria
            WHERE r.estado_actual NOT IN ('Cancelada')
            GROUP BY r.id_servicio
            ORDER BY total_reservas DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
