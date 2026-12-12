<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/config.php";

$username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS) ?? "";
$email    = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL) ?? "";
$password = filter_input(INPUT_POST, "password", FILTER_UNSAFE_RAW) ?? "";
$errors   = [];

if (filter_input(INPUT_SERVER, "REQUEST_METHOD") === "POST") {
    if (strlen($username) > 20 || !preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
        $errors["username"] = "Username must be 3–20 letters, numbers, or underscores.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    }

    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,}$/', $password)) {
        $errors["password"] = "Password must be at least 8 characters and include a letter and a number.";
    }

    if ($errors === []) {
        try {
            $stmt = $pdo->prepare("SELECT username, email FROM users WHERE username = :username OR email = :email");
            $stmt->execute(["username" => $username, "email" => $email]);
            $existing = $stmt->fetchAll();

            foreach ($existing as $row) {
                if ($row["username"] === $username) {
                    $errors["username"] = "Username already taken.";
                }
                if ($row["email"] === $email) {
                    $errors["email"] = "Email already registered.";
                }
            }

            if ($errors === []) {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare(
                    "INSERT INTO users (username, email, password_hash, created_at)
                     VALUES (:username, :email, :password_hash, NOW())"
                );
                $stmt->execute([
                    "username"      => $username,
                    "email"         => $email,
                    "password_hash" => $password_hash
                ]);

                $user_id = (int) $pdo->lastInsertId();
                session_regenerate_id(true);
                $_SESSION["user_id"] = $user_id;
                $_SESSION["username"] = $username;
                header("Location: dashboard.php");
                exit;
            }
        } catch (PDOException $e) {
            error_log("Registration failed: " . $e->getMessage());
            $errors["general"] = "Registration failed. Please try again.";
        } finally {
            $stmt = null;
        }
    }
}
?>
<?php require_once __DIR__ . "/includes/header.php"; ?>
<main>
    <h1>Register</h1>
    <?php if (isset($errors["general"])) : ?>
    <p class="error"><?= htmlspecialchars($errors["general"], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Username: <input type="text" name="username" value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"></label>
        <?php if (isset($errors["username"])) : ?>
        <p class="error"><?= htmlspecialchars($errors["username"], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <label>Email: <input type="text" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"></label>
        <?php if (isset($errors["email"])) : ?>
        <p class="error"><?= htmlspecialchars($errors["email"], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <label>Password: <input type="password" name="password"></label>
        <?php if (isset($errors["password"])) : ?>
        <p class="error"><?= htmlspecialchars($errors["password"], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Log in</a>.</p>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
