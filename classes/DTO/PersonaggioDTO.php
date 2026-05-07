<?php

declare(strict_types=1);

final class PersonaggioDTO
{
    public string $nome;
    public string $cognome;
    public int $numero;
    public string $descrizione;



    public function __construct(string $nome, string $cognome, int $numero, string $descrizione)
    {
        $this->nome = $nome;
        $this->cognome = $cognome;
        $this->numero = $numero;
        $this->descrizione = $descrizione;
    }
}
?>