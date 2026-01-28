<?php
require 'db.php';
require 'session.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || empty($password) || strlen($password) < 6) {
        $message = "Invalid email or password.";
    } else {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO users (email, password) VALUES (:email, :password)"
        );

        try {
            $stmt->execute([
                ':email' => $email,
                ':password' => $hash
            ]);

            header("Location: login.php");
            exit;

        } catch (PDOException $e) {
            $message = "Account could not be created.";
        }
    }
}
?>

<form method="POST">
    <h2>Signup</h2>

    <input type="email" name="email" required>
    <input type="password" name="password" required>

    <button type="submit">Register</button>

    <p><?= htmlspecialchars($message) ?></p>
</form>
