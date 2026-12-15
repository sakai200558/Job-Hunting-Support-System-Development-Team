<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/databases/app.db');

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);