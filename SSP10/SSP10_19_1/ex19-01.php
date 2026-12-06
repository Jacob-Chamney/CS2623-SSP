<?php

//declare(strict_types=1);

$navBase = '../../';

$username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
if ($username === null) {
    $username = "";
}

$email    = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
if ($email === null) {
    $email = "";
}

$phone    = filter_input(INPUT_POST, "phone", FILTER_SANITIZE_SPECIAL_CHARS);
if ($phone === null) {
    $phone = "";
}

$zip      = filter_input(INPUT_POST, "zip", FILTER_SANITIZE_SPECIAL_CHARS);
if ($zip === null) {
    $zip = "";
}

$url      = filter_input(INPUT_POST, "url", FILTER_SANITIZE_URL);
if ($url === null) {
    $url = "";
}

$errors = [];

$submitted = filter_input(INPUT_SERVER, "REQUEST_METHOD") === "POST";

if ($submitted) {
    if (strlen($username) > 20 || !preg_match('/^[a-zA-Z0-9]{3,20}$/', $username)) {
        $errors["username"] = "Username: 3–20 letters and digits only.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "A valid email address is required.";
    }
    if (
        strlen($phone) > 20 ||
        !preg_match('/^\(?[2-9]\d{2}\)?[-.\s]?\d{3}[-.\s]?\d{4}$/', $phone)
    ) {
        $errors["phone"] = "Enter a valid US phone number.";
    }
    if (!preg_match('/^\d{5}(-\d{4})?$/', $zip)) {
        $errors["zip"] = "Enter a 5-digit or ZIP+4 code.";
    }
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        $errors["url"] = "Enter a valid URL (include https://).";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CS2623 SSP10 Ex 19-01: Chamney</title>
        <link rel="stylesheet" href="../../CSS/main.css">
        <link rel="stylesheet" href="../../CSS/table.css">
    </head>
    <body>
        <?php require_once dirname(dirname(__DIR__)) . "/PHP/include_header.php"; ?>
        <div id="page-wrapper">
            <nav id="left-nav">
                <ul>
                    <li><a href="../SSP10_19_1/ex19-01.php">Regular Expressions</a></li>
                    <li><a href="../SSP10_20_1/ex20-01.php">Error Handling</a></li>
                </ul>
            </nav>
            <main class="with-left-nav center-text">
                <?php require_once dirname(dirname(__DIR__)) . "/PHP/include_topNav.php"; ?>
                <h1>Regular Expressions &amp; Validation</h1>
                <?php foreach ($errors as $field => $msg) : ?>
                <p class="error"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
                <?php if ($submitted && $errors === []) : ?>
                <p><strong>✓ All fields valid — ready to save.</strong></p>
                <table class="data-table">
                    <caption>Validated Values</caption>
                    <tr>
                        <th>Field</th>
                        <th>Value</th>
                    </tr>
                    <tr>
                        <td>Username</td>
                        <td><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                    <tr>
                        <td>Phone</td>
                        <td><?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                    <tr>
                        <td>ZIP</td>
                        <td><?= htmlspecialchars($zip, ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                    <tr>
                        <td>URL</td>
                        <td><?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                </table>
                <?php endif; ?>
                <form method="post">
                    <label>Username (3–20 letters/digits): <input type="text" name="username"></label><br>
                    <label>Email: <input type="text" name="email"></label><br>
                    <label>US Phone (555-867-5309): <input type="text" name="phone"></label><br>
                    <label>ZIP (12345 or 12345-6789): <input type="text" name="zip"></label><br>
                    <label>URL: <input type="text" name="url"></label><br>
                    <button type="submit">Validate</button>
                </form>
            </main>
        </div>
        <?php require_once dirname(dirname(__DIR__)) . "/PHP/include_footer.php"; ?>
    </body>
</html>
