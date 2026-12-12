<?php

declare(strict_types=1);

require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/config.php";

$task_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($task_id === false || $task_id === null) {
    header("Location: dashboard.php");
    exit;
}

if (filter_input(INPUT_SERVER, "REQUEST_METHOD") === "POST") {
    $stmt = null;

    try {
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = :id AND user_id = :uid");
        $stmt->execute(["id" => $task_id, "uid" => $_SESSION["user_id"]]);

        if ($stmt->rowCount() === 0) {
            error_log("Unauthorized delete attempt by user_id " . $_SESSION["user_id"]);
        }
    } catch (PDOException $e) {
        error_log("Task delete failed: " . $e->getMessage());
    } finally {
        $stmt = null;
    }

    header("Location: dashboard.php");
    exit;
}

$task = null;
$stmt = null;

try {
    $stmt = $pdo->prepare("SELECT id, title FROM tasks WHERE id = :id AND user_id = :uid");
    $stmt->execute(["id" => $task_id, "uid" => $_SESSION["user_id"]]);
    $task = $stmt->fetch();
} catch (PDOException $e) {
    error_log("Task load failed: " . $e->getMessage());
} finally {
    $stmt = null;
}

if (!$task) {
    header("Location: dashboard.php");
    exit;
}
?>
<?php require_once __DIR__ . "/includes/header.php"; ?>
<main>
    <h1>Delete Task</h1>
    <p>Are you sure you want to delete <strong><?= htmlspecialchars($task["title"], ENT_QUOTES, 'UTF-8') ?></strong>?</p>
    <form method="post" action="task_delete.php?id=<?= (int) $task_id ?>">
        <button type="submit">Delete Task</button>
    </form>
    <p><a href="dashboard.php">Cancel</a></p>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
