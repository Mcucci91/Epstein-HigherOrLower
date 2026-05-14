<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/gameLogic.php';

// Messaggi toast
$message = $_GET['msg'] ?? "";
$type = $_GET['type'] ?? "";

// RECORD UTENTE (solo se loggato)
$record = 0;
if (isset($_SESSION['user_id'])) {
    $record = $repo->getRecord($_SESSION['user_id']);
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

<body data-logged-in="<?= isset($_SESSION['user_id']) ? '1' : '0' ?>">

<?php include __DIR__ . '/../includes/toast.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<?php include __DIR__ . '/../includes/modal.php'; ?>

<h1 class="game-main-title">Epstein Higher or Lower!</h1>
<p class="subtitle">Indovina chi appare più volte negli Epstein Files</p>

<!-- SCORE + RECORD -->
<div class="score-bar">
    <div class="score">Score: 0</div>
    <div class="record">Record: <?= $record ?></div>
</div>

<!-- CARDS -->
<div class="cards">

    <div class="card" onclick="clickCard('left')" 
         data-id="<?= $left['ID'] ?>" 
         data-numero="<?= $left['numero'] ?>">

        <div class="card-name"><?= htmlspecialchars($left['nome'] . " " . $left['cognome']) ?></div>
        <img src="<?= $leftImg ?>" class="card-img" onerror="this.src='../Foto/default.jpg'">
        <div class="card-desc"><?= htmlspecialchars($left['descrizione']) ?></div>

        <div class="card-number"></div>
    </div>

    <div class="vs">VS</div>

    <div class="card" onclick="clickCard('right')" 
         data-id="<?= $right['ID'] ?>" 
         data-numero="<?= $right['numero'] ?>">

        <div class="card-name"><?= htmlspecialchars($right['nome'] . " " . $right['cognome']) ?></div>
        <img src="<?= $rightImg ?>" class="card-img" onerror="this.src='../Foto/default.jpg'">
        <div class="card-desc"><?= htmlspecialchars($right['descrizione']) ?></div>

        <div class="card-number"></div>
    </div>

</div>

<!-- GAME OVER MODAL -->
<div id="gameoverModal" class="modal">
    <div class="modal-content">
        <div class="go-title">GAME OVER</div>
        <div class="go-score">Hai totalizzato <span id="go-points">0</span> punti</div>
        <button class="go-btn" onclick="location.href='game.php'">Riprova</button>
    </div>
</div>

<!-- POPUP UTENTE NON LOGGATO -->
<div id="nologinModal" class="modal">
    <div class="modal-content warning-modal-content">
        <div class="go-title warning-title">ATTENZIONE</div>
        <div class="go-score warning-text">Senza login i tuoi record non saranno salvati!</div>
        <button class="go-btn" onclick="closeNoLogin()">Ho capito</button>
    </div>
</div>

<script src="script.js"></script>
<script>
    lucide.createIcons();
</script>

</body>
</html>
