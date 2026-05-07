<?php
require_once '../includes/init.php';

try {
    $dto = new UtenteDTO(
        $_POST['username'],
        $_POST['email'],
        $_POST['password'],
        0
    );

    $vo = UtenteMapper::toVO($dto);

    if ($repo->existsByEmail($vo->email()->value())) {
        $message = "Email già registrata!";
    } elseif ($repo->existsByUsername($vo->username()->value())) {
        $message = "Username già utilizzato!";
    } else {
        $repo->register($vo);
        $message = "Registrazione completata!";
    }

} catch (Exception $e) {
    $message = "Errore: " . $e->getMessage();
}

header("Location: index.php?msg=" . urlencode($message));
exit;
