<?php
/**
 * GlamStudio - Validador de Formularios
 * 
 * Proporciona métodos de validación reutilizables para
 * todos los formularios de la aplicación.
 * Acumula errores para mostrarlos al usuario.
 */

class Validator
{
    /** @var array Lista de errores de validación */
    private $errors = [];

    /** @var array Datos a validar */
    private $data = [];

    /**
     * Constructor: recibe los datos a validar.
     *
     * @param array $data Datos del formulario ($_POST, $_GET, etc.)
     */
    public function __construct(array $data = [])
    {
        $this->data = $data;
        $this->errors = [];
    }

    /**
     * Valida que un campo no esté vacío.
     *
     * @param string $field   Nombre del campo
     * @param string $label   Etiqueta legible del campo
     * @return $this Para encadenar validaciones
     */
    public function required($field, $label = null)
    {
        $label = $label ?? $field;
        $value = $this->getValue($field);

        if ($value === null || trim($value) === '') {
            $this->errors[$field] = "El campo {$label} es obligatorio.";
        }

        return $this;
    }

    /**
     * Valida que un campo tenga formato de email válido.
     *
     * @param string $field Nombre del campo
     * @param string $label Etiqueta legible
     * @return $this
     */
    public function email($field, $label = 'correo electrónico')
    {
        $value = $this->getValue($field);

        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "El {$label} no tiene un formato válido.";
        }

        return $this;
    }

    /**
     * Valida la longitud mínima de un campo.
     *
     * @param string $field  Nombre del campo
     * @param int    $min    Longitud mínima
     * @param string $label  Etiqueta legible
     * @return $this
     */
    public function minLength($field, $min, $label = null)
    {
        $label = $label ?? $field;
        $value = $this->getValue($field);

        if (!empty($value) && mb_strlen($value) < $min) {
            $this->errors[$field] = "El campo {$label} debe tener al menos {$min} caracteres.";
        }

        return $this;
    }

    /**
     * Valida la longitud máxima de un campo.
     *
     * @param string $field  Nombre del campo
     * @param int    $max    Longitud máxima
     * @param string $label  Etiqueta legible
     * @return $this
     */
    public function maxLength($field, $max, $label = null)
    {
        $label = $label ?? $field;
        $value = $this->getValue($field);

        if (!empty($value) && mb_strlen($value) > $max) {
            $this->errors[$field] = "El campo {$label} no debe superar los {$max} caracteres.";
        }

        return $this;
    }

    /**
     * Valida que un campo sea numérico.
     *
     * @param string $field Nombre del campo
     * @param string $label Etiqueta legible
     * @return $this
     */
    public function numeric($field, $label = null)
    {
        $label = $label ?? $field;
        $value = $this->getValue($field);

        if (!empty($value) && !is_numeric($value)) {
            $this->errors[$field] = "El campo {$label} debe ser un número válido.";
        }

        return $this;
    }

    /**
     * Valida formato de teléfono (solo números, 7-15 dígitos).
     *
     * @param string $field Nombre del campo
     * @param string $label Etiqueta legible
     * @return $this
     */
    public function phone($field, $label = 'teléfono')
    {
        $value = $this->getValue($field);

        if (!empty($value)) {
            // Eliminar espacios, guiones y paréntesis
            $cleaned = preg_replace('/[\s\-\(\)\+]/', '', $value);

            if (!preg_match('/^\d{7,15}$/', $cleaned)) {
                $this->errors[$field] = "El {$label} no tiene un formato válido (7-15 dígitos).";
            }
        }

        return $this;
    }

    /**
     * Valida que un campo tenga un formato de fecha válido.
     *
     * @param string $field  Nombre del campo
     * @param string $format Formato esperado (por defecto Y-m-d)
     * @param string $label  Etiqueta legible
     * @return $this
     */
    public function date($field, $format = 'Y-m-d', $label = 'fecha')
    {
        $value = $this->getValue($field);

        if (!empty($value)) {
            $date = \DateTime::createFromFormat($format, $value);

            if (!$date || $date->format($format) !== $value) {
                $this->errors[$field] = "El campo {$label} no tiene un formato de fecha válido.";
            }
        }

        return $this;
    }

    /**
     * Valida que un campo tenga un formato de hora válido (HH:MM).
     *
     * @param string $field Nombre del campo
     * @param string $label Etiqueta legible
     * @return $this
     */
    public function time($field, $label = 'hora')
    {
        $value = $this->getValue($field);

        if (!empty($value) && !preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $value)) {
            $this->errors[$field] = "El campo {$label} no tiene un formato de hora válido (HH:MM).";
        }

        return $this;
    }

    /**
     * Valida que dos campos coincidan (ej: contraseña y confirmación).
     *
     * @param string $field1 Primer campo
     * @param string $field2 Segundo campo
     * @param string $label  Etiqueta legible
     * @return $this
     */
    public function matches($field1, $field2, $label = 'Las contraseñas')
    {
        $value1 = $this->getValue($field1);
        $value2 = $this->getValue($field2);

        if ($value1 !== $value2) {
            $this->errors[$field2] = "{$label} no coinciden.";
        }

        return $this;
    }

    /**
     * Valida que un campo tenga un valor dentro de una lista permitida.
     *
     * @param string $field    Nombre del campo
     * @param array  $allowed  Valores permitidos
     * @param string $label    Etiqueta legible
     * @return $this
     */
    public function inList($field, array $allowed, $label = null)
    {
        $label = $label ?? $field;
        $value = $this->getValue($field);

        if (!empty($value) && !in_array($value, $allowed)) {
            $this->errors[$field] = "El valor seleccionado para {$label} no es válido.";
        }

        return $this;
    }

    /**
     * Valida la complejidad de una contraseña.
     * Mínimo 8 caracteres, al menos una mayúscula, una minúscula y un número.
     *
     * @param string $field Nombre del campo
     * @param string $label Etiqueta legible
     * @return $this
     */
    public function password($field, $label = 'contraseña')
    {
        $value = $this->getValue($field);

        if (!empty($value)) {
            if (mb_strlen($value) < 8) {
                $this->errors[$field] = "La {$label} debe tener al menos 8 caracteres.";
            } elseif (!preg_match('/[A-Z]/', $value)) {
                $this->errors[$field] = "La {$label} debe contener al menos una letra mayúscula.";
            } elseif (!preg_match('/[a-z]/', $value)) {
                $this->errors[$field] = "La {$label} debe contener al menos una letra minúscula.";
            } elseif (!preg_match('/[0-9]/', $value)) {
                $this->errors[$field] = "La {$label} debe contener al menos un número.";
            }
        }

        return $this;
    }

    /**
     * Verifica si la validación pasó (sin errores).
     *
     * @return bool True si no hay errores
     */
    public function passes()
    {
        return empty($this->errors);
    }

    /**
     * Verifica si la validación falló (hay errores).
     *
     * @return bool True si hay errores
     */
    public function fails()
    {
        return !empty($this->errors);
    }

    /**
     * Obtiene todos los errores de validación.
     *
     * @return array Errores indexados por nombre de campo
     */
    public function getErrors()
    {
        return $this->errors;
    }

    /**
     * Obtiene el error de un campo específico.
     *
     * @param string $field Nombre del campo
     * @return string|null Mensaje de error o null
     */
    public function getError($field)
    {
        return $this->errors[$field] ?? null;
    }

    /**
     * Obtiene el valor de un campo de los datos proporcionados.
     *
     * @param string $field Nombre del campo
     * @return mixed|null Valor del campo o null
     */
    private function getValue($field)
    {
        return $this->data[$field] ?? null;
    }

    /**
     * Sanitiza un string eliminando HTML y espacios extra.
     *
     * @param string $value Valor a sanitizar
     * @return string Valor sanitizado
     */
    public static function sanitize($value)
    {
        if ($value === null) return '';
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sanitiza un array completo de datos.
     *
     * @param array $data Datos a sanitizar
     * @return array Datos sanitizados
     */
    public static function sanitizeAll(array $data)
    {
        $sanitized = [];
        foreach ($data as $key => $value) {
            $sanitized[$key] = is_string($value) ? self::sanitize($value) : $value;
        }
        return $sanitized;
    }
}
