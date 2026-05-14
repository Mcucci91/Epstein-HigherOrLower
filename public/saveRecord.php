<?php
require_once '../includes/init.php';

if (!isset($_SESSION['user_id'])) {
    exit; // Non loggato → non salva
}

$userId = $_SESSION['user_id'];
$score = intval($_GET['score']);

$currentRecord = $repo->getRecord($userId);

if ($score > $currentRecord) {
    $repo->updateRecord($userId, $score); // Ora salva anche la data
}

echo "OK";

