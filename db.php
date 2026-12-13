<?php
// Change these values to match the MySQL user on your computer.
$pdo = new PDO('mysql:host=localhost;dbname=beginner_api;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
