<?php

$host = '';
$dbname = "";
$user = '';
$pass = '';

$connError = '';
try {
    $db = @new mysqli($host, $user, $pass, $dbname); // PHP 7 skriver annars ut användare och värd
    $connError = $db->connect_error;
} catch (mysqli_sql_exception $e) { // PHP 8.1+ kastar i stället för att sätta connect_error
    $connError = $e->getMessage();
}

if ($connError) {

    error_log('Admin DB connection failed: ' . $connError);
    http_response_code(500);
    die('Database connection failed.');
    
}

$db->set_charset('utf8mb4');

