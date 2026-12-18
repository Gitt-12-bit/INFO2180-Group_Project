<?php
/* database details - xampp uses root with no password by default */
/* change these if your mysql user is different */
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'dolphin_crm';

/* connect with pdo - any php file that needs the database includes this file to get $conn */
/* ERRMODE_EXCEPTION makes pdo throw an error instead of failing quietly */
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    /* don't show the real error to the user - it can have the database details in it */
    http_response_code(500);
    exit('Could not connect to the database.');
}
