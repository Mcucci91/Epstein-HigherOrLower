<?php

declare(strict_types=1);

final class UtenteVO
{
    private UsernameVO $username;
    private EmailVO $email;
    private PasswordVO $password;
    private int $record;

    public function __construct(UsernameVO $username, EmailVO $email, PasswordVO $password, int $record = 0)
    {
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->record = $record;
    }

    public function username(): UsernameVO { return $this->username; }
    public function email(): EmailVO { return $this->email; }
    public function password(): PasswordVO { return $this->password; }
    public function record(): int { return $this->record; }
}