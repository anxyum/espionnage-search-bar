<?php
$DB_HOST = "localhost";
$BD_USER = "root";
$BD_PASS = "root";
$DB_NAME = "reseau_espionnage";

$pdo = new PDO("mysql:dbname=$DB_NAME;host=$DB_HOST", $BD_USER, $BD_PASS);
