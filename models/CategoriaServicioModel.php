<?php
/**
 * GlamStudio - Modelo de Categorías de Servicios
 * 
 * CRUD para la tabla `categorias_servicios`.
 * Gestiona las 4 categorías principales del salón.
 */

class CategoriaServicioModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene todas las categorías.
     * @return array
     */
    public function getAll()
    {
        $stmt = $this->db->query("SELECT * FROM categorias_servicios ORDER BY id_categoria ASC");
        return $stmt->fetchAll();
    }

    /**
     * Obtiene todas las categorías con conteo de servicios activos.
     * @return array
     */
    public function getAllWithServiceCount()
    {
        $stmt = $this->db->query("
            SELECT cs.*, 
                   COUNT(s.id_servicio) AS total_servicios
            FROM categorias_servicios cs
            LEFT JOIN servicios s ON cs.id_categoria = s.id_categoria AND s.estado = 'Activo'
            GROUP BY cs.id_categoria
            ORDER BY cs.id_categoria ASC
        ");
        return $stmt->fetchAll();
    }

    /**
     * Obtiene una categoría por su ID.
     * @param int $id
     * @return array|false
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM categorias_servicios WHERE id_categoria = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crea una nueva categoría.
     * @param array $data
     * @return int ID creado
     */
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO categorias_servicios (nombre_categoria, descripcion)
            VALUES (:nombre, :descripcion)
        ");
        $stmt->execute([
            ':nombre'      => $data['nombre_categoria'],
            ':descripcion' => $data['descripcion'] ?? null,
        ]);
        return $this->db->lastInsertId();
    }

    /**
     * Actualiza una categoría.
     * @param int   $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE categorias_servicios 
            SET nombre_categoria = :nombre, descripcion = :descripcion
            WHERE id_categoria = :id
        ");
        return $stmt->execute([
            ':id'          => $id,
            ':nombre'      => $data['nombre_categoria'],
            ':descripcion' => $data['descripcion'] ?? null,
        ]);
    }

    /**
     * Elimina una categoría.
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM categorias_servicios WHERE id_categoria = :id");
        return $stmt->execute([':id' => $id]);
    }
}
