<?php
require_once '../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $utente = $repo->login($_POST['emailOrUsername'], $_POST['password']);

    if ($utente) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $utente->id();
        $_SESSION['username'] = $utente->username();
        $_SESSION['email'] = $utente->email();

        $message = "Login riuscito!";
        $type = "success";
    } else {
        $message = "Credenziali errate";
        $type = "error";
    }

    header("Location: index.php?msg=" . urlencode($message) . "&type=" . $type);
    exit;
}
