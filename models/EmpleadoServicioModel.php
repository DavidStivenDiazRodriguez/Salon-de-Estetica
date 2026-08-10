<?php
/**
 * GlamStudio - Modelo de Empleados-Servicios
 * 
 * CRUD para la tabla `empleados_servicios`.
 * Relación N:M entre empleados (esteticistas) y los servicios que ofrecen.
 */

class EmpleadoServicioModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene los servicios asignados a un empleado específico.
     * @param int $idEmpleado
     * @return array
     */
    public function getServiciosByEmpleado($idEmpleado)
    {
        $stmt = $this->db->prepare("
            SELECT es.id_empleado_servicio, s.id_servicio, s.nombre_servicio, s.precio, s.duracion_minutos, cs.nombre_categoria
            FROM empleados_servicios es
            INNER JOIN servicios s ON es.id_servicio = s.id_servicio
            INNER JOIN categorias_servicios cs ON s.id_categoria = cs.id_categoria
            WHERE es.id_usuario = :id_empleado AND s.estado = 'Activo'
            ORDER BY cs.nombre_categoria ASC, s.nombre_servicio ASC
        ");
        $stmt->execute([':id_empleado' => $idEmpleado]);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene los empleados (esteticistas) que ofrecen un servicio específico.
     * @param int $idServicio
     * @return array
     */
    public function getEmpleadosByServicio($idServicio)
    {
        $stmt = $this->db->prepare("
            SELECT es.id_empleado_servicio, u.id_usuario, CONCAT(u.nombre, ' ', u.apellido) AS nombre_empleado
            FROM empleados_servicios es
            INNER JOIN usuarios u ON es.id_usuario = u.id_usuario
            WHERE es.id_servicio = :id_servicio AND u.estado = 'Activo'
            ORDER BY u.nombre ASC
        ");
        $stmt->execute([':id_servicio' => $idServicio]);
        return $stmt->fetchAll();
    }

    /**
     * Asigna un servicio a un empleado.
     * @param int $idEmpleado
     * @param int $idServicio
     * @return int|false ID de la asignación o false si ya existe
     */
    public function assign($idEmpleado, $idServicio)
    {
        // Verificar si ya existe para evitar error de duplicate key
        if ($this->isAssigned($idEmpleado, $idServicio)) {
            return false;
        }

        $stmt = $this->db->prepare("
            INSERT INTO empleados_servicios (id_usuario, id_servicio)
            VALUES (:id_empleado, :id_servicio)
        ");
        $stmt->execute([
            ':id_empleado' => $idEmpleado,
            ':id_servicio' => $idServicio
        ]);
        return $this->db->lastInsertId();
    }

    /**
     * Elimina una asignación de servicio a empleado.
     * @param int $idEmpleado
     * @param int $idServicio
     * @return bool
     */
    public function unassign($idEmpleado, $idServicio)
    {
        $stmt = $this->db->prepare("
            DELETE FROM empleados_servicios 
            WHERE id_usuario = :id_empleado AND id_servicio = :id_servicio
        ");
        return $stmt->execute([
            ':id_empleado' => $idEmpleado,
            ':id_servicio' => $idServicio
        ]);
    }

    /**
     * Elimina todos los servicios asignados a un empleado.
     * Útil al actualizar toda la lista desde el dashboard.
     * @param int $idEmpleado
     * @return bool
     */
    public function unassignAllFromEmpleado($idEmpleado)
    {
        $stmt = $this->db->prepare("DELETE FROM empleados_servicios WHERE id_usuario = :id_empleado");
        return $stmt->execute([':id_empleado' => $idEmpleado]);
    }

    /**
     * Verifica si un empleado tiene asignado un servicio.
     * @param int $idEmpleado
     * @param int $idServicio
     * @return bool
     */
    public function isAssigned($idEmpleado, $idServicio)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM empleados_servicios 
            WHERE id_usuario = :id_empleado AND id_servicio = :id_servicio
        ");
        $stmt->execute([
            ':id_empleado' => $idEmpleado,
            ':id_servicio' => $idServicio
        ]);
        return $stmt->fetchColumn() > 0;
    }
}
