<?php

namespace Src\Validator;

class Validator
{
    private array $validators = [];
    private array $errors = [];

    public function __construct(
        private readonly array $fields,
        private readonly array $rules,
        private readonly array $messages = []
    ) {
        $this->validators = app()->settings->app['validators'] ?? [];
        $this->validate();
    }

    private function validate(): void
    {
        foreach ($this->rules as $fieldName => $fieldValidators) {
            $this->validateField($fieldName, $fieldValidators);
        }
    }

    private function validateField(string $fieldName, array $fieldValidators): void
    {
        foreach ($fieldValidators as $validatorRule) {
            // Отделяем имя валидатора от параметров (например, unique:users,login)
            [$validatorName, $rawArgs] = array_pad(explode(':', $validatorRule, 2), 2, null);
            $args = $rawArgs !== null ? explode(',', $rawArgs) : [];

            $validatorClass = $this->validators[$validatorName] ?? null;
            if ($validatorClass === null || !class_exists($validatorClass)) {
                continue;
            }

            $validator = new $validatorClass(
                $fieldName,
                $this->fields[$fieldName] ?? null,
                $args,
                $this->messages[$validatorName] ?? null
            );

            if (!$validator->rule()) {
                $this->errors[$fieldName][] = $validator->validate();
            }
        }
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }
}
