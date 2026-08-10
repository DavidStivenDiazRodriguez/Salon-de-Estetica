<?php
/**
 * GlamStudio - Modelo de Servicios
 * 
 * CRUD para la tabla `servicios`.
 * Gestiona los ~31 servicios con precios, duración e imágenes.
 * Incluye endpoint GET para consultar precios.
 */

class ServicioModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene todos los servicios con su categoría.
     * @param string|null $estado Filtrar por estado
     * @return array
     */
    public function getAll($estado = null)
    {
        $sql = "SELECT s.*, cs.nombre_categoria 
                FROM servicios s 
                INNER JOIN categorias_servicios cs ON s.id_categoria = cs.id_categoria";
        $params = [];

        if ($estado !== null) {
            $sql .= " WHERE s.estado = :estado";
            $params[':estado'] = $estado;
        }

        $sql .= " ORDER BY s.id_categoria ASC, s.nombre_servicio ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene servicios por categoría.
     * @param int         $idCategoria ID de la categoría
     * @param string|null $estado      Filtrar por estado
     * @return array
     */
    public function getByCategory($idCategoria, $estado = 'Activo')
    {
        $sql = "SELECT s.*, cs.nombre_categoria 
                FROM servicios s 
                INNER JOIN categorias_servicios cs ON s.id_categoria = cs.id_categoria
                WHERE s.id_categoria = :id_categoria";
        $params = [':id_categoria' => $idCategoria];

        if ($estado !== null) {
            $sql .= " AND s.estado = :estado";
            $params[':estado'] = $estado;
        }

        $sql .= " ORDER BY s.nombre_servicio ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene un servicio por su ID.
     * @param int $id
     * @return array|false
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT s.*, cs.nombre_categoria 
            FROM servicios s 
            INNER JOIN categorias_servicios cs ON s.id_categoria = cs.id_categoria
            WHERE s.id_servicio = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Obtiene el precio de un servicio (para el método GET del API).
     * @param int $id ID del servicio
     * @return array|false Array con nombre y precio, o false
     */
    public function getPrice($id)
    {
        $stmt = $this->db->prepare("
            SELECT id_servicio, nombre_servicio, precio, duracion_minutos
            FROM servicios 
            WHERE id_servicio = :id AND estado = 'Activo'
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crea un nuevo servicio.
     * @param array $data
     * @return int ID creado
     */
    public function create($data)
    {
        $stmt = $this->db->prepare("
            INSERT INTO servicios (id_categoria, nombre_servicio, descripcion, precio, duracion_minutos, imagen_url, estado)
            VALUES (:id_categoria, :nombre, :descripcion, :precio, :duracion, :imagen, :estado)
        ");
        $stmt->execute([
            ':id_categoria' => $data['id_categoria'],
            ':nombre'       => $data['nombre_servicio'],
            ':descripcion'  => $data['descripcion'] ?? null,
            ':precio'       => $data['precio'],
            ':duracion'     => $data['duracion_minutos'],
            ':imagen'       => $data['imagen_url'] ?? null,
            ':estado'       => $data['estado'] ?? 'Activo',
        ]);
        return $this->db->lastInsertId();
    }

    /**
     * Actualiza un servicio existente.
     * @param int   $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data)
    {
        $fields = [];
        $params = [':id' => $id];

        $allowedFields = ['id_categoria', 'nombre_servicio', 'descripcion', 'precio', 'duracion_minutos', 'imagen_url', 'estado'];

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "{$field} = :{$field}";
                $params[":{$field}"] = $data[$field];
            }
        }

        if (empty($fields)) return false;

        $sql = "UPDATE servicios SET " . implode(', ', $fields) . " WHERE id_servicio = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Elimina un servicio (soft delete).
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("UPDATE servicios SET estado = 'Inactivo' WHERE id_servicio = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Busca servicios por nombre.
     * @param string $query Término de búsqueda
     * @return array
     */
    public function search($query)
    {
        $stmt = $this->db->prepare("
            SELECT s.*, cs.nombre_categoria 
            FROM servicios s 
            INNER JOIN categorias_servicios cs ON s.id_categoria = cs.id_categoria
            WHERE s.nombre_servicio LIKE :q AND s.estado = 'Activo'
            ORDER BY s.nombre_servicio ASC
        ");
        $stmt->execute([':q' => "%{$query}%"]);
        return $stmt->fetchAll();
    }

    /**
     * Cuenta servicios, opcionalmente por categoría.
     * @param int|null $idCategoria
     * @return int
     */
    public function count($idCategoria = null)
    {
        $sql = "SELECT COUNT(*) FROM servicios WHERE estado = 'Activo'";
        $params = [];

        if ($idCategoria !== null) {
            $sql .= " AND id_categoria = :id";
            $params[':id'] = $idCategoria;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
}
