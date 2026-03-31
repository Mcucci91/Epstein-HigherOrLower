<?php

declare(strict_types=1);

final class Personaggio {
    private ?int $id;
    private string $nome;
    private string $cognome;
    private string $descrizione;
    private int $numero;


    public function __construct(?int $id, string $nome, string $cognome, string $descrizione, int $numero)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->cognome = $cognome;
        $this->descrizione = $descrizione;
        $this->numero = $numero;
    }

    public function id(): ?int { return $this->id; }
    public function nome(): string { return $this->nome; }
    public function cognome(): string { return $this->cognome; }
    public function descrizione(): string { return $this->descrizione; }
    public function numero(): int { return $this->numero; }

}
?>