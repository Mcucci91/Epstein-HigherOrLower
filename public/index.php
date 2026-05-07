<?php
require_once '../includes/init.php';
require_once '../includes/gameLogic.php';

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

<body>

<?php include '../includes/toast.php'; ?>
<?php include '../includes/navbar.php'; ?>
<?php include '../includes/modal.php'; ?>

<h1 class="title">Epstein higher or lower!</h1>
<p class="subtitle">Indovina chi appare più volte negli Epstein files</p>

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
        <button class="go-btn" onclick="location.reload()">Riprova</button>
    </div>
</div>

<!-- POPUP UTENTE NON LOGGATO -->
<div id="nologinModal" class="modal">
    <div class="modal-content">
        <div class="go-title">ATTENZIONE</div>
        <div class="go-score">Stai giocando senza login.<br>Il tuo record NON verrà salvato.</div>
        <button class="go-btn" onclick="closeNoLogin()">Ho capito</button>
    </div>
</div>

<script src="script.js"></script>
