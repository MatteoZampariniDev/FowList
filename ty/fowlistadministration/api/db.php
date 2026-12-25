<?php

$host = '';
$dbname = "";
$user = '';
$pass = '';

$db = new mysqli($host, $user, $pass, $dbname);

if ($db->connect_error) {

    error_log('Admin DB connection failed: ' . $db->connect_error);
    http_response_code(500);
    die('Database connection failed.');
    
}

$db->set_charset('utf8mb4');

