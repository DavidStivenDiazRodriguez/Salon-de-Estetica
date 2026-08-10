<?php
/**
 * GlamStudio - Modelo de Bloqueos de Calendario
 * 
 * CRUD para la tabla `bloqueos_calendario`.
 * Permite inhabilitar fechas u horas en el calendario.
 */

class BloqueoModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene todos los bloqueos con información del usuario que los creó.
     * @return array
     */
    public function getAll()
    {
        $stmt = $this->db->query("
            SELECT b.*, CONCAT(u.nombre, ' ', u.apellido) AS nombre_admin
            FROM bloqueos_calendario b
            INNER JOIN usuarios u ON b.id_usuario_bloqueo = u.id_usuario
            ORDER BY b.fecha_inicio DESC
        ");
        return $stmt->fetchAll();
    }

    /**
     * Obtiene los bloqueos vigentes (futuros o en curso).
     * @return array
     */
    public function getActive()
    {
        $stmt = $this->db->query("
            SELECT b.*, CONCAT(u.nombre, ' ', u.apellido) AS nombre_admin
            FROM bloqueos_calendario b
            INNER JOIN usuarios u ON b.id_usuario_bloqueo = u.id_usuario
            WHERE b.fecha_fin >= NOW()
            ORDER BY b.fecha_inicio ASC
        ");
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un bloqueo por su ID.
     * @param int $id
     * @return array|false
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM bloqueos_calendario WHERE id_bloqueo = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crea un nuevo bloqueo de calendario.
     * @param array $data
     * @return int ID creado
     */
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO bloqueos_calendario (id_usuario_bloqueo, fecha_inicio, fecha_fin, motivo)
            VALUES (:id_usuario, :inicio, :fin, :motivo)
        ");
        $stmt->execute([
            ':id_usuario' => $data['id_usuario_bloqueo'],
            ':inicio'     => $data['fecha_inicio'],
            ':fin'        => $data['fecha_fin'],
            ':motivo'     => $data['motivo'] ?? null,
        ]);
        return $this->db->lastInsertId();
    }

    /**
     * Actualiza un bloqueo.
     * @param int   $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE bloqueos_calendario 
            SET fecha_inicio = :inicio, fecha_fin = :fin, motivo = :motivo
            WHERE id_bloqueo = :id
        ");
        return $stmt->execute([
            ':id'     => $id,
            ':inicio' => $data['fecha_inicio'],
            ':fin'    => $data['fecha_fin'],
            ':motivo' => $data['motivo'] ?? null,
        ]);
    }

    /**
     * Elimina un bloqueo.
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM bloqueos_calendario WHERE id_bloqueo = :id");
        return $stmt->execute([':id' => $id]);
    }
}
