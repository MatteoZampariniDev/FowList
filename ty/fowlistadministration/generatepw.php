<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require "../sqlServerinfo.php"; // Laddar ditt $pdo

$username = ''; // <--- ÄNDRA TILL DITT ÖNSKADE ANVÄNDARNAMN
$password = ''; // <--- ÄNDRA TILL DITT ÖNSKADE LÖSENORD

// Skapa den säkra krypterade strängen
$hash = password_hash($password, PASSWORD_BCRYPT);

try {
    $stmt = $pdo->prepare("INSERT INTO admin_users (username, password_hash) VALUES (:user, :hash)");
    $stmt->execute([':user' => $username, ':hash' => $hash]);
    echo "Användaren har skapats framgångsrikt i PDO-databasen!";
} catch (PDOException $e) {
    echo "Kunde inte skapa användare: ";
}
