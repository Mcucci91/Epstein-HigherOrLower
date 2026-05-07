<?php

declare(strict_types=1);

final class EmailVO
{
    private string $value;

    public function __construct(string $value)
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Email non valida");
        }
        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }
}