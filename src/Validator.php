<?php

namespace Validator;

class Validator
{
    protected array $data;
    protected array $errors = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function validate(array $rules): bool
    {
        foreach ($rules as $field => $rule) {
            $value = $this->data[$field] ?? null;

            if ($rule === 'required' && empty($value)) {
                $this->errors[$field] = "Поле $field обязательно для заполнения";
            }
            
            if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $this->errors[$field] = "Поле $field должно быть корректным email";
            }
        }

        return empty($this->errors);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}