<?php

namespace FL\QBJSParserBundle\Model\Filter;

class FilterValue
{

    private mixed $value;

    private string $label;

    public function __construct(mixed $value, string $label)
    {
        $this->value = $value;
        $this->label = $label;
    }

    public function getValue(): mixed
    {
        return $this->value;
    }

    public function getLabel(): string
    {
        return $this->label;
    }
}
