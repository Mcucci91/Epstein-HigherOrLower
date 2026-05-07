<?php

declare(strict_types=1);

final class PasswordVO
{
    private string $value;

    public function __construct(string $value)
    {
        if (strlen($value) < 6) {
            throw new InvalidArgumentException("Password troppo corta, minimo 6 caratteri");
        }
        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }
}