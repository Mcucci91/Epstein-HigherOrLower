<?php

declare(strict_types=1);

final class Utente {
    private ?int $id;
    private string $username;
    private string $email;
    private string $password;
    private int $record = 0;


    public function __construct(?int $id, string $username, string $email, string $password, int $record)
    {
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->record = $record;
    }

    public function id(): ?int { return $this->id; }
    public function username(): string { return $this->username; }
    public function email(): string { return $this->email; }
    public function password(): string { return $this->password; }
    public function record(): int { return $this->record; }

}
?>