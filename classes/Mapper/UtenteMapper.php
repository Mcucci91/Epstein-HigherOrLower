<?php

declare(strict_types=1);

final class UtenteMapper
{
    // DTO → VO
    public static function toVO(UtenteDTO $dto): UtenteVO
    {
        return new UtenteVO(
            new UsernameVO($dto->username),
            new EmailVO($dto->mail),
            new PasswordVO($dto->password),
            $dto->record
        );
    }

    // VO → Entity
    public static function toEntity(UtenteVO $vo, ?int $id = null): Utente
    {
        return new Utente(
            $id,
            $vo->username()->value(),
            $vo->email()->value(),
            $vo->password()->value(),
            $vo->record()
        );
    }

    // Entity → DTO
    public static function toDTO(Utente $entity): UtenteDTO
    {
        return new UtenteDTO(
            $entity->username(),
            $entity->email(),
            $entity->password(),
            $entity->record()
        );
    }
}