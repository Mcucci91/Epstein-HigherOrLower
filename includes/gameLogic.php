<?php

$stmt = $pdo->query("SELECT * FROM personaggi ORDER BY RAND() LIMIT 2");
$personaggi = $stmt->fetchAll(PDO::FETCH_ASSOC);

$left = $personaggi[0];
$right = $personaggi[1];

$leftImg = "../Foto/" . $left['ID'] . ".jpg";
$rightImg = "../Foto/" . $right['ID'] . ".jpg";
