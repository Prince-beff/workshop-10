<?php
require 'db.php';
require 'session.php';

if (isset($_POST['logout'])) {

    session_unset();
    session_destroy();

    header("Location: login.php");
    exit;
}

/* Auth check */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

/* Fetch email */
$stmt = $pdo->prepare(
    "SELECT email FROM users WHERE id = :id"
);

$stmt->execute([
    ':id' => $_SESSION['user_id']
]);

$user = $stmt->fetch();
?>

<h2>Dashboard</h2>

<p>
Welcome:
<?= htmlspecialchars($user['email']); ?>
</p>

<form method="POST">
    <button name="logout">Logout</button>
</form>
