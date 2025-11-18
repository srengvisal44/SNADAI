<?php
$host = 'localhost';
$db   = 'snadai_db';
$user = 'root';
$pass = '1234';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
require 'vendor/autoload.php';

\Stripe\Stripe::setApiKey('sk_test_51RqbolFUsud1M9XMBnCDrG0oEzXha2nENZKfuRdndvaxra7x3JcXwMurNF2lyKnSoW1TpiS5TkTzQUkjIUq5shKP00DFcyLbZJ'); // SECRET KEY from dashboard
$stripe_public_key = 'pk_test_51RqbolFUsud1M9XMtBLAEedMyB5j5is4T53kWc6xMQWdW5rmzpDr4bWYsRN8Q4rKA9jRa6diSeDLo3UU5C3jxeDF00ylyXTLXD'; 
