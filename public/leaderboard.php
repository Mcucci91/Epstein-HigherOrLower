<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';
include __DIR__ . '/../includes/navbar.php';

$allTime = $pdo->query("SELECT username, record FROM utenti ORDER BY record DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
$monthly = $pdo->query("SELECT username, record FROM utenti WHERE MONTH(data_record)=MONTH(NOW()) AND YEAR(data_record)=YEAR(NOW()) ORDER BY record DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
$weekly = $pdo->query("SELECT username, record FROM utenti WHERE YEARWEEK(data_record,1)=YEARWEEK(NOW(),1) ORDER BY record DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
$daily = $pdo->query("SELECT username, record FROM utenti WHERE DATE(data_record)=CURDATE() ORDER BY record DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);

function renderTable(string $title, array $data): void
{
    echo "<div class='lb-board'>";
    echo "<h2 class='lb-title'>$title</h2>";
    echo "<table class='lb-table'>";
    echo "<thead><tr><th>Posizione</th><th>Utente</th><th>Punteggio</th></tr></thead><tbody>";

    if (empty($data)) {
        echo "<tr><td colspan='3'>Nessun dato disponibile</td></tr>";
    } else {
        foreach ($data as $i => $row) {
            $rank = $i + 1;
            $medal = $i === 0 ? '🥇' : ($i === 1 ? '🥈' : ($i === 2 ? '🥉' : ''));
            echo "<tr><td>{$rank}° $medal</td><td>{$row['username']}</td><td>{$row['record']}</td></tr>";
        }
    }

    echo "</tbody></table></div>";
}
?>

<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const userToggle = document.getElementById("userToggle");
        const dropdownMenu = document.getElementById("dropdownMenu");

        if (userToggle && dropdownMenu) {
            userToggle.addEventListener("click", () => {
                dropdownMenu.classList.toggle("active");
            });

            document.addEventListener("click", (e) => {
                if (!userToggle.contains(e.target) && !dropdownMenu.contains(e.target)) {
                    dropdownMenu.classList.remove("active");
                }
            });
        }
    });
</script>

<body>
    <h1 class="lb-main-title">Leaderboard</h1>
    <div class="lb-container">
        <?php
        renderTable("All Time", $allTime);
        renderTable("Mensile", $monthly);
        renderTable("Settimanale", $weekly);
        renderTable("Giornaliera", $daily);
        ?>
    </div>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>


</body>

</html>