<?php
declare(strict_types=1);
session_start();

require_once 'DB.php';
require_once 'VO/UsernameVO.php';
require_once 'VO/EmailVO.php';
require_once 'VO/PasswordVO.php';
require_once 'VO/UtenteVO.php';
require_once 'DTO/UtenteDTO.php';
require_once 'Mapper/UtenteMapper.php';
require_once 'Repo/UtenteRepo.php';
require_once 'Entity/Utente.php';

$pdo = getPDO();
$repo = new UtenteRepo($pdo);

$message = "";

// --- REGISTRAZIONE ---
if (isset($_POST['action']) && $_POST['action'] === 'register') {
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
            $message = "Registrazione completata! Ora puoi fare login.";
        }

    } catch (Exception $e) {
        $message = "Errore: " . $e->getMessage();
    }
}

// --- LOGIN ---
if (isset($_POST['action']) && $_POST['action'] === 'login') {
    $utente = $repo->login($_POST['emailOrUsername'], $_POST['password']);

    if ($utente) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $utente->id();
        $_SESSION['username'] = $utente->username();
        $_SESSION['email'] = $utente->email();

        $message = "Login riuscito! Benvenuto " . $_SESSION['username'];
    } else {
        $message = "Credenziali errate";
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<title>Epstein Higher or Lower</title>

<!-- COLLEGAMENTO AL CSS ESTERNO -->
<link rel="stylesheet" href="style.css">

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2>Epstein higher or lower!</h2>

    <div class="nav-right">
        <span class="nav-link">Quiz Giornaliero</span>
        <span class="nav-link">Leaderboard</span>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <span class="nav-link" onclick="openModal()">Login</span>
        <?php else: ?>
            <span class="nav-link"><?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="logout.php" class="nav-link">Logout</a>
        <?php endif; ?>
    </div>
</div>

<!-- TITOLO E SOTTOTITOLO -->
<h1 class="title">Epstein higher or lower!</h1>
<p class="subtitle">Indovina chi appare più volte negli Epstein files</p>

<!-- SCORE -->
<div class="score-bar">
    <div>Score: 0</div>
    <div>Record: 0</div>
</div>

<!-- CARDS -->
<div class="cards">
    <div class="card" onclick="clickCard('left')">
        <div class="inner-box"></div>
    </div>

    <div class="vs">VS</div>

    <div class="card" onclick="clickCard('right')">
        <div class="inner-box"></div>
    </div>
</div>

<!-- MESSAGGI -->
<div class="message">
    <?= htmlspecialchars($message) ?>
</div>

<!-- MODAL LOGIN/REGISTER -->
<div class="modal" id="modal">
    <div class="modal-content">

        <span class="close" onclick="closeModal()">✖</span>

        <!-- LOGIN -->
        <div id="loginForm">
            <h2>Login</h2>
            <form method="POST">
                <input type="hidden" name="action" value="login">
                <input type="text" name="emailOrUsername" placeholder="Email o Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>

            <div class="switch">
                Non hai un account? <span onclick="showRegister()">Registrati</span>
            </div>
        </div>

        <!-- REGISTER -->
        <div id="registerForm" style="display:none;">
            <h2>Registrazione</h2>
            <form method="POST">
                <input type="hidden" name="action" value="register">
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Registrati</button>
            </form>

            <div class="switch">
                Hai già un account? <span onclick="showLogin()">Login</span>
            </div>
        </div>

    </div>
</div>

<script>
function openModal() {
    document.getElementById("modal").classList.add("active");
}

function closeModal() {
    document.getElementById("modal").classList.remove("active");
}

function showRegister() {
    document.getElementById("loginForm").style.display = "none";
    document.getElementById("registerForm").style.display = "block";
}

function showLogin() {
    document.getElementById("registerForm").style.display = "none";
    document.getElementById("loginForm").style.display = "block";
}

function clickCard(side) {
    alert("Hai scelto: " + side);
}

window.onclick = function(e) {
    const modal = document.getElementById("modal");
    if (e.target === modal) closeModal();
}
</script>

</body>
</html>
