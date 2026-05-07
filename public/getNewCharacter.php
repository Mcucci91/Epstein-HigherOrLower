<?php
require_once '../includes/init.php';

$keep = intval($_GET['keep']);

$stmt = $pdo->prepare("SELECT * FROM personaggi WHERE ID != ? ORDER BY RAND() LIMIT 1");
$stmt->execute([$keep]);
$personaggio = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($personaggio);

