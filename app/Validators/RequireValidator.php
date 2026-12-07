<?php

namespace Validators;

use Src\Validator\AbstractValidator;

class RequireValidator extends AbstractValidator
{
    protected string $message = 'Field :field is required';

    public function rule(): bool
    {
        if (is_string($this->value)) {
            return trim($this->value) !== '';
        }
        return !empty($this->value);
    }
}
