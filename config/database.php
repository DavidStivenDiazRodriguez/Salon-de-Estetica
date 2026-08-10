<?php
/**
 * GlamStudio - Conexión a Base de Datos
 * 
 * Establece la conexión PDO a MySQL (XAMPP) con manejo de errores.
 * Usa patrón singleton para reutilizar la conexión.
 */

class Database
{
    // Configuración de conexión (XAMPP por defecto)
    private static $host = 'localhost';
    private static $port = '3306';
    private static $dbName = 'glamstudio_db';
    private static $username = 'root';
    private static $password = ''; // XAMPP por defecto no tiene contraseña
    private static $charset = 'utf8mb4';

    // Instancia singleton de PDO
    private static $connection = null;

    /**
     * Obtiene la conexión PDO a la base de datos.
     * Si no existe, la crea con configuración segura.
     *
     * @return PDO Instancia de conexión PDO
     * @throws PDOException Si la conexión falla
     */
    public static function getConnection()
    {
        if (self::$connection === null) {
            try {
                $dsn = sprintf(
                    'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                    self::$host,
                    self::$port,
                    self::$dbName,
                    self::$charset
                );

                self::$connection = new PDO($dsn, self::$username, self::$password, [
                    // Lanzar excepciones en caso de error SQL
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    // Retornar resultados como arrays asociativos por defecto
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    // Desactivar prepared statements emulados (usar los nativos de MySQL)
                    PDO::ATTR_EMULATE_PREPARES   => false,
                    // Configurar zona horaria de la conexión
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '-05:00'"
                ]);
            } catch (PDOException $e) {
                // En producción, loguear el error y mostrar mensaje genérico
                error_log('Error de conexión a la base de datos: ' . $e->getMessage());
                die(json_encode([
                    'success' => false,
                    'message' => 'Error al conectar con la base de datos. Por favor, intente más tarde.'
                ]));
            }
        }

        return self::$connection;
    }

    /**
     * Cierra la conexión a la base de datos.
     */
    public static function closeConnection()
    {
        self::$connection = null;
    }

    /**
     * Prevenir la clonación de la instancia (patrón singleton).
     */
    private function __clone() {}

    /**
     * Prevenir la deserialización de la instancia (patrón singleton).
     */
    public function __wakeup()
    {
        throw new \Exception("No se puede deserializar un singleton.");
    }
}
