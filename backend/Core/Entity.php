<?php

namespace Core;

class Entity
{
    protected array $fields;

    public function __construct(array $fields = [])
    {
        $this->fields = $fields;
    }

    public function __get(string $name): mixed
    {
        if (!array_key_exists($name, $this->fields)) {
            throw new \InvalidArgumentException('Champ inconnu : ' . $name);
        }

        return $this->fields[$name];
    }
}
