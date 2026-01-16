<?php 
declare(strict_types=1);

namespace Framework;
class Container {
    private array $definitions = [];
    public function addDefinitions(array $definitions): void {
        dd($definitions);
        $this->definitions = array_merge($this->definitions, $definitions);
    }
}