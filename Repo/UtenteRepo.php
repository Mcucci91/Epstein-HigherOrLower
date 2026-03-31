<?php

declare(strict_types=1);

final class UtenteRepo
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Registrazione utente
     */
    public function register(UtenteVO $utenteVO): Utente
    {
        // Hash della password
        $hashedPassword = password_hash($utenteVO->password()->value(), PASSWORD_BCRYPT);

        $stmt = $this->pdo->prepare(
            "INSERT INTO utenti (username, mail, password, record) VALUES (:username, :email, :password, :record)"
        );

        $stmt->execute([
            ':username' => $utenteVO->username()->value(),
            ':email' => $utenteVO->email()->value(),
            ':password' => $hashedPassword,
            ':record' => $utenteVO->record(),
        ]);

        $id = (int)$this->pdo->lastInsertId();

        // Ritorna l'entity completa
        return new Utente(
            $id,
            $utenteVO->username()->value(),
            $utenteVO->email()->value(),
            $hashedPassword,
            $utenteVO->record()
        );
    }

    /**
     * Login utente
     */
    public function login(string $emailOrUsername, string $password): ?Utente
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM utenti WHERE mail = :input OR username = :input LIMIT 1"
        );

        $stmt->execute([':input' => $emailOrUsername]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null; // utente non trovato
        }

        // Verifica password
        if (!password_verify($password, $row['password'])) {
            return null; // password sbagliata
        }

        // Ritorna l'entity completa
        return new Utente(
            (int)$row['ID'],
            $row['username'],
            $row['mail'],
            $row['password'],
            (int)$row['record']
        );
    }

    /**
     * Controlla se l'email esiste già
     */
    public function existsByEmail(string $email): bool
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM utenti WHERE mail = :email");
        $stmt->execute([':email' => $email]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Controlla se lo username esiste già
     */
    public function existsByUsername(string $username): bool
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM utenti WHERE username = :username");
        $stmt->execute([':username' => $username]);
        return (int)$stmt->fetchColumn() > 0;
    }
}