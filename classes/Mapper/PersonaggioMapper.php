<?php

declare(strict_types=1);

final class PersonaggioMapper
{
    // DTO → Entity
    public static function toEntity(PersonaggioDTO $dto, ?int $id = null): Personaggio
    {
        return new Personaggio(
            $id,
            $dto->nome,
            $dto->cognome,
            $dto->descrizione,
            $dto->numero
        );
    }

    // Entity → DTO
    public static function toDTO(Personaggio $entity): PersonaggioDTO
    {
        return new PersonaggioDTO(
            $entity->nome(),
            $entity->cognome(),
            $entity->numero(),
            $entity->descrizione()
        );
    }
}