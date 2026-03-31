<?php

declare(strict_types=1);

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
        $message = "Login riuscito! Benvenuto " . $utente->username();
    } else {
        $message = "Credenziali errate";
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<title>Higher or Lower</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f172a, #020617);
    color: white;
}

/* NAVBAR */
.navbar {
    display: flex;
    justify-content: space-between;
    padding: 20px 40px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
}

.login-btn {
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    border: none;
    padding: 10px 18px;
    border-radius: 25px;
    color: white;
    cursor: pointer;
    transition: 0.3s;
}

.login-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px #8b5cf6;
}

/* CENTER */
.container {
    text-align: center;
    margin-top: 50px;
}

.cards {
    display: flex;
    justify-content: center;
    gap: 80px;
    margin-top: 60px;
}

.card {
    width: 240px;
    height: 280px;
    border-radius: 25px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-10px) scale(1.05);
    box-shadow: 0 0 25px rgba(139,92,246,0.6);
}

.inner-box {
    width: 150px;
    height: 110px;
    background: rgba(255,255,255,0.2);
    border-radius: 15px;
}

.vs {
    font-size: 32px;
    opacity: 0.7;
}

/* MODAL */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);

    display: flex;
    justify-content: center;
    align-items: center;

    opacity: 0;
    pointer-events: none;
    transition: 0.3s;
}

.modal.active {
    opacity: 1;
    pointer-events: all;
}

.modal-content {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(20px);
    padding: 30px;
    border-radius: 20px;
    width: 320px;
    transform: scale(0.8);
    transition: 0.3s;
}

.modal.active .modal-content {
    transform: scale(1);
}

.modal input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 8px;
    border: none;
}

.modal button {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: white;
    cursor: pointer;
}

.close {
    float: right;
    cursor: pointer;
}

.switch {
    margin-top: 10px;
    font-size: 14px;
}

.switch span {
    color: #a78bfa;
    cursor: pointer;
}

.message {
    margin-top: 20px;
    color: #facc15;
}
</style>
</head>

<body>

<div class="navbar">
    <h2>Higher or Lower</h2>
    <button class="login-btn" onclick="openModal()">Login</button>
</div>

<div class="container">
    <p>Indovina chi appare più volte negli Epstein files</p>

    <div class="cards">
        <div class="card" onclick="clickCard('left')">
            <div class="inner-box"></div>
        </div>

        <div class="vs">VS</div>

        <div class="card" onclick="clickCard('right')">
            <div class="inner-box"></div>
        </div>
    </div>

    <div class="message">
        <?= htmlspecialchars($message) ?>
    </div>
</div>

<!-- MODAL -->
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

// chiudi clic fuori
window.onclick = function(e) {
    const modal = document.getElementById("modal");
    if (e.target === modal) closeModal();
}
</script>

</body>
</html>