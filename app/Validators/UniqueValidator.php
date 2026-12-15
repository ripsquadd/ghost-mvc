<?php

namespace Validators;

use Illuminate\Database\Capsule\Manager as Capsule;
use Ripsquadd\Validator\Rules\AbstractValidator;

class UniqueValidator extends AbstractValidator
{
    protected string $message = 'Field :field must be unique';

    public function rule(): bool
    {
        if (empty($this->value)) {
            return true;
        }

        return !Capsule::table($this->args[0])
            ->where($this->args[1], $this->value)
            ->exists();
    }
}
