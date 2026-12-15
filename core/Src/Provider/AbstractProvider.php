<?php

namespace Src\Provider;

use Src\Application;

abstract class AbstractProvider
{
    public function __construct(
        protected readonly Application $app
    ) {}

    abstract public function register(): void;
    abstract public function boot(): void;
}
