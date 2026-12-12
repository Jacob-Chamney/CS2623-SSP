<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/config.php";

$username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS) ?? "";
$password = filter_input(INPUT_POST, "password", FILTER_UNSAFE_RAW) ?? "";
$errors   = [];

if (filter_input(INPUT_SERVER, "REQUEST_METHOD") === "POST") {
    try {
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM users WHERE username = :username");
        $stmt->execute(["username" => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = (int) $user["id"];
            $_SESSION["username"] = $user["username"];
            header("Location: dashboard.php");
            exit;
        } else {
            $errors["login"] = "Invalid credentials";
        }
    } catch (PDOException $e) {
        error_log("Login failed: " . $e->getMessage());
        $errors["login"] = "Invalid credentials";
    } finally {
        $stmt = null;
    }
}
?>
<?php require_once __DIR__ . "/includes/header.php"; ?>
<main>
    <h1>Login</h1>
    <?php if (isset($errors["login"])) : ?>
    <p class="error"><?= htmlspecialchars($errors["login"], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Username: <input type="text" name="username" value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"></label>
        <label>Password: <input type="password" name="password"></label>
        <button type="submit">Log in</button>
    </form>
    <p>Need an account? <a href="register.php">Register</a>.</p>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
