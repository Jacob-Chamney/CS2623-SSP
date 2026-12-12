<?php

//declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/config.php";

$username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
if ($username === null) {
    $username = "";
}

$email    = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
if ($email === null) {
    $email = "";
}

$password = filter_input(INPUT_POST, "password", FILTER_UNSAFE_RAW);
if ($password === null) {
    $password = "";
}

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
        }
    }
}
?>
<?php require_once __DIR__ . "/includes/header.php"; ?>
<main>
    <h1>Register</h1>
    <?php if (isset($errors["general"])) : ?>
    <p class="error"><?php e($errors["general"]); ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Username: <input type="text" name="username" value="<?php e($username); ?>"></label>
        <?php if (isset($errors["username"])) : ?>
        <p class="error"><?php e($errors["username"]); ?></p>
        <?php endif; ?>
        <label>Email: <input type="text" name="email" value="<?php e($email); ?>"></label>
        <?php if (isset($errors["email"])) : ?>
        <p class="error"><?php e($errors["email"]); ?></p>
        <?php endif; ?>
        <label>Password: <input type="password" name="password"></label>
        <?php if (isset($errors["password"])) : ?>
        <p class="error"><?php e($errors["password"]); ?></p>
        <?php endif; ?>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Log in</a>.</p>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
