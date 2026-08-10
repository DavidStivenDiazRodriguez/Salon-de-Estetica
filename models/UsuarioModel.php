<?php
/**
 * GlamStudio - Modelo de Usuarios
 * 
 * CRUD para la tabla `usuarios`.
 * Gestiona administradores, clientes y empleados del salón.
 * Incluye métodos de búsqueda y autenticación.
 */

class UsuarioModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene todos los usuarios con su rol (JOIN).
     * @param string|null $estado Filtrar por estado (Activo/Inactivo)
     * @return array Lista de usuarios
     */
    public function getAll($estado = null)
    {
        $sql = "SELECT u.*, r.nombre_rol 
                FROM usuarios u 
                INNER JOIN roles r ON u.id_rol = r.id_rol";
        $params = [];

        if ($estado !== null) {
            $sql .= " WHERE u.estado = :estado";
            $params[':estado'] = $estado;
        }

        $sql .= " ORDER BY u.fecha_registro DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un usuario por su ID con su rol.
     * @param int $id ID del usuario
     * @return array|false
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT u.*, r.nombre_rol 
            FROM usuarios u 
            INNER JOIN roles r ON u.id_rol = r.id_rol
            WHERE u.id_usuario = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Obtiene un usuario por su email.
     * @param string $email Email del usuario
     * @return array|false
     */
    public function getByEmail($email)
    {
        $stmt = $this->db->prepare("
            SELECT u.*, r.nombre_rol 
            FROM usuarios u 
            INNER JOIN roles r ON u.id_rol = r.id_rol
            WHERE u.email = :email
        ");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Crea un nuevo usuario.
     * @param array $data Datos del usuario
     * @return int ID del usuario creado
     */
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO usuarios (id_rol, nombre, apellido, email, telefono, password_hash, estado)
            VALUES (:id_rol, :nombre, :apellido, :email, :telefono, :password_hash, :estado)
        ");
        $stmt->execute([
            ':id_rol'        => $data['id_rol'],
            ':nombre'        => $data['nombre'],
            ':apellido'      => $data['apellido'],
            ':email'         => $data['email'],
            ':telefono'      => $data['telefono'] ?? null,
            ':password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
            ':estado'        => $data['estado'] ?? 'Activo',
        ]);
        return $this->db->lastInsertId();
    }

    /**
     * Actualiza un usuario existente.
     * @param int   $id   ID del usuario
     * @param array $data Datos a actualizar
     * @return bool
     */
    public function update($id, $data)
    {
        $fields = [];
        $params = [':id' => $id];

        foreach (['id_rol', 'nombre', 'apellido', 'email', 'telefono', 'estado'] as $field) {
            if (isset($data[$field])) {
                $fields[] = "{$field} = :{$field}";
                $params[":{$field}"] = $data[$field];
            }
        }

        if (empty($fields)) return false;

        $sql = "UPDATE usuarios SET " . implode(', ', $fields) . " WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Actualiza la contraseña de un usuario.
     * @param int    $id          ID del usuario
     * @param string $newPassword Nueva contraseña en texto plano
     * @return bool
     */
    public function updatePassword($id, $newPassword)
    {
        $stmt = $this->db->prepare("
            UPDATE usuarios SET password_hash = :hash WHERE id_usuario = :id
        ");
        return $stmt->execute([
            ':id'   => $id,
            ':hash' => password_hash($newPassword, PASSWORD_BCRYPT),
        ]);
    }

    /**
     * Elimina un usuario (soft delete: cambia estado a Inactivo).
     * @param int $id ID del usuario
     * @return bool
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("
            UPDATE usuarios SET estado = 'Inactivo' WHERE id_usuario = :id
        ");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Verifica las credenciales de un usuario para login.
     * @param string $email    Email del usuario
     * @param string $password Contraseña en texto plano
     * @return array|false Datos del usuario si las credenciales son válidas
     */
    public function authenticate($email, $password)
    {
        $user = $this->getByEmail($email);

        if ($user && $user['estado'] === 'Activo' && password_verify($password, $user['password_hash'])) {
            return $user;
        }

        return false;
    }

    /**
     * Verifica si un email ya existe en la base de datos.
     * @param string   $email Email a verificar
     * @param int|null $excludeId ID de usuario a excluir (para edición)
     * @return bool
     */
    public function emailExists($email, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) FROM usuarios WHERE email = :email";
        $params = [':email' => $email];

        if ($excludeId !== null) {
            $sql .= " AND id_usuario != :id";
            $params[':id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Obtiene usuarios por rol.
     * @param string $nombreRol Nombre del rol
     * @return array
     */
    public function getByRole($nombreRol)
    {
        $stmt = $this->db->prepare("
            SELECT u.*, r.nombre_rol 
            FROM usuarios u 
            INNER JOIN roles r ON u.id_rol = r.id_rol
            WHERE r.nombre_rol = :nombre_rol AND u.estado = 'Activo'
            ORDER BY u.nombre ASC
        ");
        $stmt->execute([':nombre_rol' => $nombreRol]);
        return $stmt->fetchAll();
    }

    /**
     * Busca usuarios por nombre, apellido o email.
     * @param string $query Término de búsqueda
     * @return array
     */
    public function search($query)
    {
        $stmt = $this->db->prepare("
            SELECT u.*, r.nombre_rol 
            FROM usuarios u 
            INNER JOIN roles r ON u.id_rol = r.id_rol
            WHERE u.nombre LIKE :q OR u.apellido LIKE :q OR u.email LIKE :q
            ORDER BY u.nombre ASC
        ");
        $stmt->execute([':q' => "%{$query}%"]);
        return $stmt->fetchAll();
    }

    /**
     * Cuenta el total de usuarios.
     * @param string|null $estado Filtrar por estado
     * @return int
     */
    public function count($estado = null)
    {
        $sql = "SELECT COUNT(*) FROM usuarios";
        $params = [];

        if ($estado !== null) {
            $sql .= " WHERE estado = :estado";
            $params[':estado'] = $estado;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
}
