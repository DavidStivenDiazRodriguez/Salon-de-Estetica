<?php
/**
 * GlamStudio - Modelo de Roles
 * 
 * CRUD para la tabla `roles`.
 * Gestiona los roles de control de acceso: Admin, Cliente, Empleado.
 */

class RolModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene todos los roles.
     * @return array Lista de roles
     */
    public function getAll()
    {
        $stmt = $this->db->query("SELECT * FROM roles ORDER BY id_rol ASC");
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un rol por su ID.
     * @param int $id ID del rol
     * @return array|false Datos del rol o false
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM roles WHERE id_rol = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Obtiene un rol por su nombre.
     * @param string $nombre Nombre del rol
     * @return array|false Datos del rol o false
     */
    public function getByName($nombre)
    {
        $stmt = $this->db->prepare("SELECT * FROM roles WHERE nombre_rol = :nombre");
        $stmt->execute([':nombre' => $nombre]);
        return $stmt->fetch();
    }

    /**
     * Crea un nuevo rol.
     * @param array $data Datos del rol (nombre_rol, descripcion)
     * @return int ID del rol creado
     */
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO roles (nombre_rol, descripcion)
            VALUES (:nombre_rol, :descripcion)
        ");
        $stmt->execute([
            ':nombre_rol'  => $data['nombre_rol'],
            ':descripcion' => $data['descripcion'] ?? null,
        ]);
        return $this->db->lastInsertId();
    }

    /**
     * Actualiza un rol existente.
     * @param int   $id   ID del rol
     * @param array $data Datos a actualizar
     * @return bool Resultado de la operación
     */
    public function update($id, $data)
    {
        $stmt = $this->db->prepare("
            UPDATE roles 
            SET nombre_rol = :nombre_rol, descripcion = :descripcion
            WHERE id_rol = :id
        ");
        return $stmt->execute([
            ':id'          => $id,
            ':nombre_rol'  => $data['nombre_rol'],
            ':descripcion' => $data['descripcion'] ?? null,
        ]);
    }

    /**
     * Elimina un rol por su ID.
     * @param int $id ID del rol
     * @return bool Resultado de la operación
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM roles WHERE id_rol = :id");
        return $stmt->execute([':id' => $id]);
    }
}
