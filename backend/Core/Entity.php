<?php

namespace Core;

class Entity
{
    protected array $fields;

    public function __construct(array $fields = [])
    {
        $this->fields = $fields;
    }
}
