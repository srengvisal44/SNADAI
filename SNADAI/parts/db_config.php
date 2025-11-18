<?php
$servername = "localhost";
$username = "root";
$password = "1234";
$dbname = "snadai_db";


// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

require 'vendor/autoload.php';

\Stripe\Stripe::setApiKey('sk_test_51RqbolFUsud1M9XMBnCDrG0oEzXha2nENZKfuRdndvaxra7x3JcXwMurNF2lyKnSoW1TpiS5TkTzQUkjIUq5shKP00DFcyLbZJ'); // SECRET KEY from dashboard
$stripe_public_key = 'pk_test_51RqbolFUsud1M9XMtBLAEedMyB5j5is4T53kWc6xMQWdW5rmzpDr4bWYsRN8Q4rKA9jRa6diSeDLo3UU5C3jxeDF00ylyXTLXD'; 
?>