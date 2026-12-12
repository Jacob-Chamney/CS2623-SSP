<?php

declare(strict_types=1);

require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/config.php";

$status = filter_input(INPUT_GET, "status", FILTER_SANITIZE_SPECIAL_CHARS) ?? "";
if (!in_array($status, ["pending", "in_progress", "done"], true)) {
    $status = "";
}

$priority = filter_input(INPUT_GET, "priority", FILTER_SANITIZE_SPECIAL_CHARS) ?? "";
if (!in_array($priority, ["low", "medium", "high"], true)) {
    $priority = "";
}

$keyword = filter_input(INPUT_GET, "keyword", FILTER_SANITIZE_SPECIAL_CHARS) ?? "";
if (strlen($keyword) > 100) {
    $keyword = "";
}

$tasks = [];
$dbError = "";
$stmt = null;

try {
    $sql = "SELECT id, title, priority, status, due_date
            FROM tasks
            WHERE user_id = :user_id
              AND (:status_filter = '' OR status = :status_value)
              AND (:priority_filter = '' OR priority = :priority_value)
            ORDER BY id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "user_id" => $_SESSION["user_id"],
        "status_filter" => $status,
        "status_value" => $status,
        "priority_filter" => $priority,
        "priority_value" => $priority
    ]);
    $tasks = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Task list failed: " . $e->getMessage());
    $dbError = "Could not load tasks.";
} finally {
    $stmt = null;
}

if ($keyword !== "") {
    $tasks = array_filter($tasks, fn($task) => str_contains($task["title"], $keyword));
}

$now = new DateTime("now", new DateTimeZone("America/Chicago"));
?>
<?php require_once __DIR__ . "/includes/header.php"; ?>
<main>
    <h1>Dashboard</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION["username"], ENT_QUOTES, 'UTF-8') ?>!</p>
    <p>Tasks: <?= (int) count($tasks) ?></p>

    <?php if ($dbError !== "") : ?>
    <p class="error"><?= htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="get">
        <label>Status:
            <select name="status">
                <option value="">All</option>
                <option value="pending" <?= $status === "pending" ? "selected" : "" ?>>Pending</option>
                <option value="in_progress" <?= $status === "in_progress" ? "selected" : "" ?>>In Progress</option>
                <option value="done" <?= $status === "done" ? "selected" : "" ?>>Done</option>
            </select>
        </label>
        <label>Priority:
            <select name="priority">
                <option value="">All</option>
                <option value="low" <?= $priority === "low" ? "selected" : "" ?>>Low</option>
                <option value="medium" <?= $priority === "medium" ? "selected" : "" ?>>Medium</option>
                <option value="high" <?= $priority === "high" ? "selected" : "" ?>>High</option>
            </select>
        </label>
        <label>Keyword: <input type="text" name="keyword" value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"></label>
        <button type="submit">Filter</button>
    </form>

    <?php if ($dbError === "" && count($tasks) === 0) : ?>
    <p>No tasks found.</p>
    <?php elseif ($dbError === "") : ?>
    <table>
        <tr>
            <th>Title</th>
            <th>Priority</th>
            <th>Status</th>
            <th>Due Date</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($tasks as $task) : ?>
        <?php
        $priority_class = match ($task["priority"]) {
            "high" => "priority-high",
            "medium" => "priority-medium",
            "low" => "priority-low",
            default => ""
        };
        $status_label = match ($task["status"]) {
            "pending" => "Pending",
            "in_progress" => "In Progress",
            "done" => "Done",
            default => $task["status"]
        };
        $due_display = "";
        $overdue = false;
        if ($task["due_date"] !== null) {
            $due = new DateTime($task["due_date"]);
            $diff = $now->diff($due);
            $overdue = ($diff->invert === 1 && $task["status"] !== "done");
            $due_display = $due->format("Y-m-d");
        }
        ?>
        <tr<?= $overdue ? ' class="overdue"' : '' ?>>
            <td><?= htmlspecialchars($task["title"], ENT_QUOTES, 'UTF-8') ?></td>
            <td class="<?= $priority_class ?>"><?= htmlspecialchars(ucfirst($task["priority"]), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($status_label, ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($due_display, ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <a href="task_edit.php?id=<?= (int) $task["id"] ?>">Edit</a>
                <a href="task_delete.php?id=<?= (int) $task["id"] ?>">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
