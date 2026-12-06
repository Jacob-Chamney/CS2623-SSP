<?php

//declare(strict_types=1);

require_once dirname(__DIR__) . "/config.php";

class DatabaseException extends RuntimeException
{
    public function __construct($message, $code = 0, $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}

$navBase = '../../';

$pdo = null;
$dbMessage = "";
$rows = [];
$count = 0;

try {
    try {
        $pdo = new PDO(
            "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4",
            $dbUser,
            $dbPass
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("DB connection failed: " . $e->getMessage());
        throw new DatabaseException("Database unavailable", 503, $e);
    }
} catch (DatabaseException $e) {
    $dbMessage = "A database error occurred. Please try again.";
}

if ($pdo !== null) {
    try {
        $stmt = $pdo->prepare("SELECT id, name FROM users WHERE active = :active");
        $stmt->execute(["active" => 1]);
        $rows = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Query error: " . $e->getMessage());
        $rows = [];
        $dbMessage = "A database error occurred. Please try again.";
    } finally {
        $stmt = null;
    }
}

if ($dbMessage === "") {
    $result = $pdo ? $pdo->query("SELECT COUNT(*) FROM users") : false;
    $count = $result ? $result->fetchColumn() : 0;
    if ($count === false) {
        $count = 0;
    }
}

$data = "";
$fileError = false;

try {
    $handle = fopen(__DIR__ . "/data.txt", "r");
    if ($handle === false) {
        throw new RuntimeException("Cannot open file");
    }
    $data = fread($handle, 4096);
} catch (PDOException $e) {
    error_log("Resource error: " . $e->getMessage());
    $data = "";
    $fileError = true;
} catch (RuntimeException $e) {
    error_log("Resource error: " . $e->getMessage());
    $data = "";
    $fileError = true;
} finally {
    if (isset($handle) && $handle !== false) {
        fclose($handle);
    }
}

$now = new DateTime("now", new DateTimeZone("America/Chicago"));
$timestamp = $now->format("Y-m-d H:i:s T");
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CS2623 SSP10 Ex 20-01: Chamney</title>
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
                <h1>Error Handling &amp; Exceptions</h1>
                <h2>Database Connection</h2>
                <?php if ($dbMessage !== "") : ?>
                <p class="error"><?= htmlspecialchars($dbMessage, ENT_QUOTES, 'UTF-8') ?></p>
                <?php else : ?>
                <p>Total users: <?= htmlspecialchars((string) $count, ENT_QUOTES, 'UTF-8') ?></p>
                <table class="data-table">
                    <caption>Active Users</caption>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                    </tr>
                    <?php foreach ($rows as $row) : ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $row["id"], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $row["name"], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
                <?php endif; ?>
                <h2>File Read</h2>
                <?php if ($fileError) : ?>
                <p class="error">The requested resource is temporarily unavailable.</p>
                <?php else : ?>
                <p><?= htmlspecialchars($data, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                <p><strong>Page generated:</strong> <?= htmlspecialchars($timestamp, ENT_QUOTES, 'UTF-8') ?></p>
            </main>
        </div>
        <?php require_once dirname(dirname(__DIR__)) . "/PHP/include_footer.php"; ?>
    </body>
</html>
