<?php
require 'db.php';
require 'session.php';

$error = "";

/* CSRF token */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST['csrf_token']) ||
        $_POST['csrf_token'] !== $_SESSION['csrf_token']
    ) {
        die("Invalid request.");
    }

    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = "Invalid email or password.";
    } else {

        $stmt = $pdo->prepare(
            "SELECT id, password FROM users WHERE email = :email"
        );

        $stmt->execute([':email' => $email]);

        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<form method="POST">
    <h2>Login</h2>

    <!-- removing csrf token -->
    <input type="hidden" name="csrf_token"
           value="<?= $_SESSION['csrf_token']; ?>">

    <input type="email" name="email" required>
    <input type="password" name="password" required>

    <button type="submit">Login</button>

    <p><?= htmlspecialchars($error) ?></p>
</form>
