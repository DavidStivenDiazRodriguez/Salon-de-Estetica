<?php
/**
 * GlamStudio - Modelo de Historial de Estados
 * 
 * CRUD para la tabla `historial_estados`.
 * Trazabilidad de cada cambio de estado en las reservas.
 * Los registros se crean automáticamente por el trigger trg_historial_estado_reserva.
 */

class HistorialEstadoModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene el historial de estados de una reserva.
     * @param int $idReserva
     * @return array
     */
    public function getByReserva($idReserva)
    {
        $stmt = $this->db->prepare("
            SELECT h.*, CONCAT(u.nombre, ' ', u.apellido) AS nombre_usuario
            FROM historial_estados h
            INNER JOIN usuarios u ON h.id_usuario_cambio = u.id_usuario
            WHERE h.id_reserva = :id
            ORDER BY h.fecha_cambio DESC
        ");
        $stmt->execute([':id' => $idReserva]);
        return $stmt->fetchAll();
    }

    /**
     * Crea un registro de historial manualmente.
     * (Normalmente lo hace el trigger, pero se puede usar directamente)
     * @param array $data
     * @return int
     */
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO historial_estados (id_reserva, id_usuario_cambio, estado_anterior, estado_nuevo, comentarios)
            VALUES (:id_reserva, :id_usuario, :anterior, :nuevo, :comentarios)
        ");
        $stmt->execute([
            ':id_reserva'  => $data['id_reserva'],
            ':id_usuario'  => $data['id_usuario_cambio'],
            ':anterior'    => $data['estado_anterior'],
            ':nuevo'       => $data['estado_nuevo'],
            ':comentarios' => $data['comentarios'] ?? null,
        ]);
        return $this->db->lastInsertId();
    }

    /**
     * Obtiene todo el historial con filtros.
     * @param array $filters
     * @return array
     */
    public function getAll($filters = [])
    {
        $sql = "SELECT h.*, 
                       CONCAT(u.nombre, ' ', u.apellido) AS nombre_usuario,
                       r.fecha_reserva
                FROM historial_estados h
                INNER JOIN usuarios u ON h.id_usuario_cambio = u.id_usuario
                INNER JOIN reservas r ON h.id_reserva = r.id_reserva";
        $conditions = [];
        $params = [];

        if (!empty($filters['id_reserva'])) {
            $conditions[] = "h.id_reserva = :id_reserva";
            $params[':id_reserva'] = $filters['id_reserva'];
        }
        if (!empty($filters['fecha_desde'])) {
            $conditions[] = "h.fecha_cambio >= :fecha_desde";
            $params[':fecha_desde'] = $filters['fecha_desde'];
        }
        if (!empty($filters['fecha_hasta'])) {
            $conditions[] = "h.fecha_cambio <= :fecha_hasta";
            $params[':fecha_hasta'] = $filters['fecha_hasta'] . ' 23:59:59';
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        $sql .= " ORDER BY h.fecha_cambio DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
