<?php

namespace App\Core;

/**
 * Validación declarativa sencilla.
 *   Validator::make($data, ['correo' => 'required|email', 'cp' => 'required|digits:5'], ['correo' => 'Correo'])
 */
class Validator
{
    public static function make(array $data, array $rules, array $labels = []): array
    {
        $errors = [];
        foreach ($rules as $field => $ruleString) {
            $value = $data[$field] ?? null;
            $value = is_string($value) ? trim($value) : $value;
            $label = $labels[$field] ?? ucfirst(str_replace('_', ' ', $field));
            $empty = $value === null || $value === '';

            foreach (explode('|', $ruleString) as $rule) {
                [$name, $arg] = array_pad(explode(':', $rule, 2), 2, null);
                if ($name !== 'required' && $empty) {
                    continue;
                }
                $error = match ($name) {
                    'required' => $empty ? "{$label} es obligatorio." : null,
                    'email' => filter_var($value, FILTER_VALIDATE_EMAIL) ? null : "{$label} no es un correo válido.",
                    'digits' => preg_match('/^\d{' . (int) $arg . '}$/', (string) $value) ? null : "{$label} debe tener {$arg} dígitos.",
                    'numeric' => is_numeric($value) ? null : "{$label} debe ser numérico.",
                    'min' => mb_strlen((string) $value) >= (int) $arg ? null : "{$label} debe tener al menos {$arg} caracteres.",
                    'max' => mb_strlen((string) $value) <= (int) $arg ? null : "{$label} no debe exceder {$arg} caracteres.",
                    'date' => strtotime((string) $value) !== false ? null : "{$label} no es una fecha válida.",
                    'in' => in_array((string) $value, array_map('strval', (array) config('catalogos.' . $arg, explode(',', (string) $arg))), true) ? null : "{$label} tiene un valor no válido.",
                    'same' => (string) $value === (string) ($data[$arg] ?? null) ? null : "{$label} no coincide.",
                    'regex' => preg_match((string) $arg, (string) $value) ? null : "{$label} tiene un formato no válido.",
                    'password' => self::passwordSegura((string) $value) ? null : "{$label} debe tener al menos 8 caracteres, con letras y números.",
                    default => throw new \InvalidArgumentException("Regla desconocida: {$name}"),
                };
                if ($error) {
                    $errors[$field] = $error;
                    break;
                }
            }
        }
        return $errors;
    }

    public static function passwordSegura(string $password): bool
    {
        return mb_strlen($password) >= 8 && preg_match('/[A-Za-z]/', $password) && preg_match('/\d/', $password);
    }
}
