<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../classes/DB.php';
require_once __DIR__ . '/../classes/Repo/UtenteRepo.php';
require_once __DIR__ . '/../classes/DTO/UtenteDTO.php';
require_once __DIR__ . '/../classes/Mapper/UtenteMapper.php';
require_once __DIR__ . '/../classes/VO/UtenteVO.php';

$pdo = getPDO();
$repo = new UtenteRepo($pdo);

$message = "";
