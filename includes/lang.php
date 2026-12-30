<?php
$lang = $_GET['lang'] ?? 'en';

if (!in_array($lang, ['en', 'es'], true)) {
    $lang = 'en';
}

$t = require __DIR__ . "/../lang/$lang.php";
