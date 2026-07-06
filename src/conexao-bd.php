<?php

use Dotenv\Dotenv;

require_once "vendor/autoload.php";
//caregar as variáveis do arquivo .env
$dotenv= Dotenv::createImmutable(__DIR__. '/../');
$dotenv->load();

$host= $_ENV['DB_HOST'];
$dbname= $_ENV['DB_NAME'];
$user= $_ENV['DB_USER'];
$pass= $_ENV['DB_PASS'];

$pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);

