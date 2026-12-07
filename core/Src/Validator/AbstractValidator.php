<?php

namespace Src\Validator;

abstract class AbstractValidator
{
    protected string $message = 'Field :field is invalid';
    protected array $messageKeys = [];

    public function __construct(
        protected readonly string $field,
        protected readonly mixed $value,
        protected readonly array $args = [],
        ?string $message = null
    ) {
        if ($message !== null) {
            $this->message = $message;
        }

        $this->messageKeys = [
            ':value' => is_scalar($this->value) ? (string) $this->value : '',
            ':field' => $this->field,
        ];
    }

    public function validate(): string|true
    {
        return $this->rule() ? true : $this->messageError();
    }

    private function messageError(): string
    {
        return str_replace(
            array_keys($this->messageKeys),
            array_values($this->messageKeys),
            $this->message
        );
    }

    // Конкретное правило проверки реализуется в классах-наследниках
    abstract public function rule(): bool;
}
