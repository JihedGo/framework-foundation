<?php

declare(strict_types=1);

namespace Framework;

class Container
{
    private array $definitions = [];
    public function addDefinitions(array $definitions): void
    {
        $this->definitions = [...$this->definitions, ...$definitions];
        dd($this->definitions);
    }
}
