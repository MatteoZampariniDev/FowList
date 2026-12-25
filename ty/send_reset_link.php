<?php
// Include database connection
$beta = ((is_numeric(strpos($_SERVER['PHP_SELF'],"Beta")))? "Beta": "");
include "sqlServerinfo{$beta}.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the email submitted via the form
    $email = $_POST['email'];

    // Check if the email exists in the database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email AND id > 0 ORDER BY id LIMIT 1");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Mail the stored address: the typed one may only match it by collation
        $email = $user["email"];
        // At most one mail per address every 5 minutes; a token starts with its creation time in hex
        $pending_stmt = $pdo->prepare("SELECT token FROM password_reset WHERE email = :email");
        $pending_stmt->bindParam(':email', $email);
        $pending_stmt->execute();
        foreach ($pending_stmt->fetchAll(PDO::FETCH_COLUMN) as $pending_token) {
            $age = time() - hexdec(substr($pending_token, 0, 8));
            if ($age >= 0 && $age < 300) {
                header("Location: reset_link_sent.php");
                exit;
            }
        }
        $delete_stmt = $pdo->prepare("DELETE FROM password_reset WHERE email = :email");
        $delete_stmt->bindParam(':email', $email);
        $delete_stmt->execute();

        // Generate a random token for password reset
        $token = sprintf('%08x', time()) . bin2hex(random_bytes(28));

        // Store the token in the database along with the user's email
        $insert_stmt = $pdo->prepare("INSERT INTO password_reset (email, token) VALUES (:email, :token)");
        $insert_stmt->bindParam(':email', $email);
        $insert_stmt->bindParam(':token', $token);
        $insert_stmt->execute();

        // Construct the password reset link with the token
        $reset_link = "https://fowlist.com/reset_password.php?token=$token";

        // Send an email with the password reset link to the user
        $to = $email;
        $subject = "Password Reset Link";
        $message = "Your Username is {$user["username"]}. Click the link below to reset your password:\n$reset_link";
        $headers = "From: feedback@fowlist.com";
        mail($to, $subject, $message, $headers);
    }

    // Same answer whether or not the address is registered
    header("Location: reset_link_sent.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>
    <h2>Reset Password</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?>">
        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <button type="submit">Reset Password</button>
    </form>
</body>
</html>