<?php

namespace Src\Exceptions;
use RuntimeException;

class RedirectException extends RuntimeException
{
    public function __construct(
        public readonly string $url
    ) {
        parent::__construct("Redirect to {$url}", 302);
    }
}