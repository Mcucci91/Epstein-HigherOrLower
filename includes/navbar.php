<div class="navbar">
    <h2>Epstein higher or lower!</h2>

    <div class="nav-right">
        <span class="nav-link">Quiz Giornaliero</span>
        <span class="nav-link">Leaderboard</span>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <span class="nav-link" onclick="openModal()">Login</span>
        <?php else: ?>
            <div class="user-div" id="userToggle">

                <div class="user-div-icon">
                    <i data-lucide="user" class="user-icon"></i>
                </div>

                <span class="nav-link">
                    <?= htmlspecialchars($_SESSION['username']) ?>
                </span>

                <div class="dropdown-menu" id="dropdownMenu">
                    <a href="logout.php" class="nav-link">Logout</a>
                </div>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php echo "<!-- NAVBAR LOADED -->"; ?>
