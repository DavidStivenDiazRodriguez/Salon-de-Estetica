<?php
/**
 * GlamStudio - Modelo de Horarios
 * 
 * CRUD para la tabla `horarios_estetica`.
 * Gestiona los días y rangos de atención del salón.
 */

class HorarioModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene todos los horarios.
     * @return array
     */
    public function getAll()
    {
        $stmt = $this->db->query("
            SELECT * FROM horarios_estetica 
            ORDER BY FIELD(dia_semana, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo')
        ");
        return $stmt->fetchAll();
    }

    /**
     * Obtiene solo los horarios activos.
     * @return array
     */
    public function getActive()
    {
        $stmt = $this->db->query("
            SELECT * FROM horarios_estetica 
            WHERE estado = 'Activo'
            ORDER BY FIELD(dia_semana, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo')
        ");
        return $stmt->fetchAll();
    }

    /**
     * Obtiene el horario de un día específico.
     * @param string $diaSemana Nombre del día
     * @return array|false
     */
    public function getByDay($diaSemana)
    {
        $stmt = $this->db->prepare("SELECT * FROM horarios_estetica WHERE dia_semana = :dia");
        $stmt->execute([':dia' => $diaSemana]);
        return $stmt->fetch();
    }

    /**
     * Obtiene un horario por su ID.
     * @param int $id
     * @return array|false
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM horarios_estetica WHERE id_horario = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Actualiza un horario.
     * @param int   $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE horarios_estetica 
            SET hora_apertura = :apertura, hora_cierre = :cierre, estado = :estado
            WHERE id_horario = :id
        ");
        return $stmt->execute([
            ':id'       => $id,
            ':apertura' => $data['hora_apertura'],
            ':cierre'   => $data['hora_cierre'],
            ':estado'   => $data['estado'],
        ]);
    }

    /**
     * Verifica si el salón atiende en una fecha dada.
     * @param string $fecha Fecha en formato Y-m-d
     * @return array|false Horario del día o false
     */
    public function isOpenOnDate($fecha)
    {
        $dayOfWeek = date('N', strtotime($fecha)); // 1=Lunes, 7=Domingo
        $days = ['', 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo'];
        $dayName = $days[$dayOfWeek];

        $stmt = $this->db->prepare("
            SELECT * FROM horarios_estetica 
            WHERE dia_semana = :dia AND estado = 'Activo'
        ");
        $stmt->execute([':dia' => $dayName]);
        return $stmt->fetch();
    }
}
