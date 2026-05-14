<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';

// Se l'utente è loggato e ha già visto le regole → vai direttamente al gioco
if (isset($_SESSION['user_id']) && !empty($_SESSION['rules_seen'])) {
    header("Location: game.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Epstein Higher or Lower</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="rules-container">

    <h1 class="rules-title">Regole del Gioco</h1>

    <p class="rules-text">
        Epstein Higher or Lower è un gioco in cui ti vengono mostrati due personaggi
        comparsi negli Epstein Files. Il tuo obiettivo è indovinare quale dei due
        appare più volte nei documenti.
        <br><br>
        Ogni risposta corretta aumenta il tuo punteggio.  
        Ogni errore termina immediatamente la partita.
        <br><br>
        Se sei registrato, il tuo record verrà salvato automaticamente.
    </p>

    <form action="startGame.php" method="post">
        <button class="go-btn" onclick="window.location.href='game.php'">Gioca!</button>
    </form>

</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>
