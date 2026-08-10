<?php
/**
 * GlamStudio - Modelo de Logs de Auditoría
 * 
 * CRUD para la tabla `logs_auditoria`.
 * Permite visualizar el historial de acciones del sistema.
 * La inserción la maneja el AuditLogger.
 */

class LogAuditoriaModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene todos los logs, opcionalmente filtrados.
     * @param array $filters
     * @param int   $limit
     * @param int   $offset
     * @return array
     */
    public function getAll($filters = [], $limit = 100, $offset = 0)
    {
        $sql = "SELECT l.*, CONCAT(u.nombre, ' ', u.apellido) AS nombre_usuario, u.email
                FROM logs_auditoria l
                LEFT JOIN usuarios u ON l.id_usuario = u.id_usuario";
        
        $conditions = [];
        $params = [];

        if (!empty($filters['id_usuario'])) {
            $conditions[] = "l.id_usuario = :id_usuario";
            $params[':id_usuario'] = $filters['id_usuario'];
        }
        if (!empty($filters['accion'])) {
            $conditions[] = "l.accion = :accion";
            $params[':accion'] = $filters['accion'];
        }
        if (!empty($filters['tabla_afectada'])) {
            $conditions[] = "l.tabla_afectada = :tabla_afectada";
            $params[':tabla_afectada'] = $filters['tabla_afectada'];
        }
        if (!empty($filters['fecha_desde'])) {
            $conditions[] = "l.fecha_evento >= :fecha_desde";
            $params[':fecha_desde'] = $filters['fecha_desde'] . ' 00:00:00';
        }
        if (!empty($filters['fecha_hasta'])) {
            $conditions[] = "l.fecha_evento <= :fecha_hasta";
            $params[':fecha_hasta'] = $filters['fecha_hasta'] . ' 23:59:59';
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        $sql .= " ORDER BY l.fecha_evento DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        
        // Bindear parámetros de forma segura
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Cuenta el total de logs para paginación.
     * @param array $filters
     * @return int
     */
    public function count($filters = [])
    {
        $sql = "SELECT COUNT(*) FROM logs_auditoria l";
        
        $conditions = [];
        $params = [];

        if (!empty($filters['id_usuario'])) {
            $conditions[] = "l.id_usuario = :id_usuario";
            $params[':id_usuario'] = $filters['id_usuario'];
        }
        if (!empty($filters['accion'])) {
            $conditions[] = "l.accion = :accion";
            $params[':accion'] = $filters['accion'];
        }
        if (!empty($filters['tabla_afectada'])) {
            $conditions[] = "l.tabla_afectada = :tabla_afectada";
            $params[':tabla_afectada'] = $filters['tabla_afectada'];
        }
        if (!empty($filters['fecha_desde'])) {
            $conditions[] = "l.fecha_evento >= :fecha_desde";
            $params[':fecha_desde'] = $filters['fecha_desde'] . ' 00:00:00';
        }
        if (!empty($filters['fecha_hasta'])) {
            $conditions[] = "l.fecha_evento <= :fecha_hasta";
            $params[':fecha_hasta'] = $filters['fecha_hasta'] . ' 23:59:59';
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Obtiene un log por su ID.
     * @param int $id
     * @return array|false
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT l.*, CONCAT(u.nombre, ' ', u.apellido) AS nombre_usuario, u.email
            FROM logs_auditoria l
            LEFT JOIN usuarios u ON l.id_usuario = u.id_usuario
            WHERE l.id_log = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Obtiene la lista de acciones únicas para filtros.
     * @return array
     */
    public function getUniqueActions()
    {
        $stmt = $this->db->query("SELECT DISTINCT accion FROM logs_auditoria ORDER BY accion ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Obtiene la lista de tablas afectadas únicas para filtros.
     * @return array
     */
    public function getUniqueTables()
    {
        $stmt = $this->db->query("SELECT DISTINCT tabla_afectada FROM logs_auditoria WHERE tabla_afectada IS NOT NULL ORDER BY tabla_afectada ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
