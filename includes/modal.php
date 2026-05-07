<div class="modal" id="modal">
    <div class="modal-content">

        <span class="close" onclick="closeModal()">✖</span>

        <!-- LOGIN -->
        <div id="loginForm">
            <h2>Login</h2>
            <form method="POST" action="login.php">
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
            <form method="POST" action="register.php">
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

