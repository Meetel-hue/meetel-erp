<?php

namespace App\Core;

class Validator
{
    private array $errors = [];

    public function __construct(private array $data)
    {
    }

    public static function make(array $data): self
    {
        return new self($data);
    }

    public function required(string $field, string $label = null): self
    {
        $label = $label ?? $field;
        if (empty(trim((string)($this->data[$field] ?? '')))) {
            $this->errors[$field] = "$label is required.";
        }
        return $this;
    }

    public function email(string $field): self
    {
        if (!empty($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = 'A valid email is required.';
        }
        return $this;
    }

    public function numeric(string $field): self
    {
        if (!empty($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[$field] = ucfirst($field) . ' must be numeric.';
        }
        return $this;
    }

    public function in(string $field, array $values): self
    {
        if (!empty($this->data[$field]) && !in_array($this->data[$field], $values, true)) {
            $this->errors[$field] = ucfirst($field) . ' is invalid.';
        }
        return $this;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
