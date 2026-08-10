<?php
/**
 * GlamStudio - Logger Centralizado de Auditoría
 * 
 * Registra cada acción realizada en el sistema en la tabla
 * logs_auditoria. Satisface el requerimiento obligatorio de
 * auditar todas las operaciones CRUD.
 * 
 * Cada registro incluye: usuario, acción, tabla afectada,
 * registro afectado, detalles en JSON e IP de origen.
 */

class AuditLogger
{
    /**
     * Registra una acción en la tabla de auditoría.
     *
     * @param int|null $idUsuario         ID del usuario que realizó la acción (null para acciones de sistema)
     * @param string   $accion            Nombre de la acción. Ejemplo: "CREAR_RESERVA", "LOGIN_EXITOSO"
     * @param string   $tablaAfectada     Nombre de la tabla afectada. Ejemplo: "reservas", "usuarios"
     * @param int|null $idRegistroAfectado ID del registro afectado en la tabla
     * @param mixed    $detalles          Datos adicionales (se convierten a JSON)
     * @param string|null $ip             IP de origen (se detecta automáticamente si es null)
     * @return bool True si el log se registró correctamente
     */
    public static function log(
        $idUsuario,
        $accion,
        $tablaAfectada = null,
        $idRegistroAfectado = null,
        $detalles = null,
        $ip = null
    ) {
        try {
            $db = Database::getConnection();

            // Detectar IP automáticamente si no se proporcionó
            if ($ip === null) {
                $ip = self::getClientIP();
            }

            // Convertir detalles a JSON si no es string
            $detallesJson = null;
            if ($detalles !== null) {
                $detallesJson = is_string($detalles) ? $detalles : json_encode($detalles, JSON_UNESCAPED_UNICODE);
            }

            $stmt = $db->prepare("
                INSERT INTO logs_auditoria 
                    (id_usuario, accion, tabla_afectada, id_registro_afectado, detalles_json, ip_origen, fecha_evento)
                VALUES 
                    (:id_usuario, :accion, :tabla_afectada, :id_registro_afectado, :detalles_json, :ip_origen, NOW())
            ");

            $stmt->execute([
                ':id_usuario'           => $idUsuario,
                ':accion'               => $accion,
                ':tabla_afectada'       => $tablaAfectada,
                ':id_registro_afectado' => $idRegistroAfectado,
                ':detalles_json'        => $detallesJson,
                ':ip_origen'            => $ip,
            ]);

            return true;
        } catch (\PDOException $e) {
            // Si falla el log, registrar en el error_log de PHP
            // pero no interrumpir la operación principal
            error_log('Error al registrar auditoría: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Registra un evento de login exitoso.
     *
     * @param int    $idUsuario ID del usuario
     * @param string $email     Email usado para el login
     */
    public static function logLogin($idUsuario, $email)
    {
        self::log($idUsuario, 'LOGIN_EXITOSO', 'usuarios', $idUsuario, [
            'email' => $email,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Registra un intento de login fallido.
     *
     * @param string $email Email usado en el intento
     */
    public static function logLoginFailed($email)
    {
        self::log(null, 'LOGIN_FALLIDO', 'usuarios', null, [
            'email' => $email,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Registra un evento de logout.
     *
     * @param int $idUsuario ID del usuario
     */
    public static function logLogout($idUsuario)
    {
        self::log($idUsuario, 'LOGOUT', 'usuarios', $idUsuario);
    }

    /**
     * Registra una operación CRUD genérica.
     *
     * @param int    $idUsuario    ID del usuario
     * @param string $operacion    CREAR, LEER, ACTUALIZAR, ELIMINAR
     * @param string $tabla        Tabla afectada
     * @param int    $idRegistro   ID del registro
     * @param mixed  $detalles     Datos adicionales
     */
    public static function logCrud($idUsuario, $operacion, $tabla, $idRegistro, $detalles = null)
    {
        $accion = strtoupper($operacion) . '_' . strtoupper($tabla);
        self::log($idUsuario, $accion, $tabla, $idRegistro, $detalles);
    }

    /**
     * Registra un cambio de estado en una reserva.
     *
     * @param int    $idUsuario      ID del usuario que hizo el cambio
     * @param int    $idReserva      ID de la reserva
     * @param string $estadoAnterior Estado previo
     * @param string $estadoNuevo    Nuevo estado
     */
    public static function logCambioEstado($idUsuario, $idReserva, $estadoAnterior, $estadoNuevo)
    {
        self::log($idUsuario, 'CAMBIAR_ESTADO_RESERVA', 'reservas', $idReserva, [
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo'    => $estadoNuevo,
            'timestamp'       => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Detecta la dirección IP del cliente.
     * Considera proxies y load balancers.
     *
     * @return string Dirección IP del cliente
     */
    private static function getClientIP()
    {
        $ipKeys = [
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        ];

        foreach ($ipKeys as $key) {
            if (!empty($_SERVER[$key])) {
                // X-Forwarded-For puede contener múltiples IPs separadas por coma
                $ip = explode(',', $_SERVER[$key])[0];
                $ip = trim($ip);

                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }

        return '0.0.0.0';
    }
}
