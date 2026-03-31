<?php

declare(strict_types=1);

final class UtenteDTO
{
    public string $username;
    public string $mail;
    public string $password;
    public int $record;



    public function __construct(string $username, string $mail, string $password, int $record)
    {
        $this->username = $username;
        $this->mail = $mail;
        $this->password = $password;
        $this->record = $record;
    }
}
?>