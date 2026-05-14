<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';

// Segna che l'utente ha visto le regole
$_SESSION['rules_seen'] = true;

// Avvia il gioco
header("Location: game.php");
exit;
