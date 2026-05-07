<?php

declare(strict_types=1);

final class UsernameVO
{
    private string $value;

    public function __construct(string $value)
    {
        if (strlen($value) < 3 || strlen($value) > 20) {
            throw new InvalidArgumentException("Username deve essere tra 3 e 20 caratteri");
        }
        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }
}