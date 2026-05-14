<div class="navbar">
    <h2>Epstein higher or lower!</h2>

    <div class="nav-right">
        <?php
        // Determina la pagina corrente
        $currentPage = basename($_SERVER['PHP_SELF']);

        // Se siamo in quiz.php → mostra "Gioca!" al posto di "Quiz Giornaliero"
        if ($currentPage === 'quiz.php') {
            echo '<span class="nav-link" onclick="window.location.href=\'game.php\'">Gioca!</span>';
        } else {
            echo '<span class="nav-link" onclick="window.location.href=\'quiz.php\'">Quiz Giornaliero</span>';
        }

        // Se siamo in leaderboard.php → mostra "Gioca!" al posto di "Leaderboard"
        if ($currentPage === 'leaderboard.php') {
            echo '<span class="nav-link" onclick="window.location.href=\'game.php\'">Gioca!</span>';
        } else {
            echo '<span class="nav-link" onclick="window.location.href=\'leaderboard.php\'">Leaderboard</span>';
        }

        // Se siamo in info.php → mostra "Gioca!" al posto di "Info"
        if ($currentPage === 'info.php') {
            echo '<span class="nav-link" onclick="window.location.href=\'game.php\'">Gioca!</span>';
        } else {
            echo '<span class="nav-link" onclick="window.location.href=\'info.php\'">Info</span>';
        }
        ?>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <span class="nav-link" onclick="openModal()">Login</span>
        <?php else: ?>
            <div class="user-div" id="userToggle">
                <div class="user-div-icon">
                    <i data-lucide="user" class="user-icon"></i>
                </div>
                <span class="nav-link"><?= htmlspecialchars($_SESSION['username']) ?></span>
                <div class="dropdown-menu" id="dropdownMenu">
                    <a href="logout.php" class="nav-link">Logout</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php echo "<!-- NAVBAR LOADED -->"; ?>
