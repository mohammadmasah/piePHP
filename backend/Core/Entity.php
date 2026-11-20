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

    public function __set(string $name, mixed $value): void
    {
        if (!array_key_exists($name, $this->fields) || $name === 'id') {
            throw new \InvalidArgumentException('Champ non modifiable : ' . $name);
        }

        $this->fields[$name] = $value;
    }
}
