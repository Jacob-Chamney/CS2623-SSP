<?php

//declare(strict_types=1);

require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/config.php";

$status = filter_input(INPUT_GET, "status", FILTER_SANITIZE_SPECIAL_CHARS);
if ($status === null) {
    $status = "";
}
if (!in_array($status, ["pending", "in_progress", "done"], true)) {
    $status = "";
}

$priority = filter_input(INPUT_GET, "priority", FILTER_SANITIZE_SPECIAL_CHARS);
if ($priority === null) {
    $priority = "";
}
if (!in_array($priority, ["low", "medium", "high"], true)) {
    $priority = "";
}

$keyword = filter_input(INPUT_GET, "keyword", FILTER_SANITIZE_SPECIAL_CHARS);
if ($keyword === null) {
    $keyword = "";
}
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
              AND (:priority_filter = '' OR priority = :priority_value)";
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
    $filtered = [];
    foreach ($tasks as $task) {
        if (strpos($task["title"], $keyword) !== false) {
            $filtered[] = $task;
        }
    }
    $tasks = $filtered;
}

$now = new DateTime("now", new DateTimeZone("America/Chicago"));
?>
<?php require_once __DIR__ . "/includes/header.php"; ?>
<main>
    <h1>Dashboard</h1>
    <p>Welcome, <?php e($_SESSION["username"]); ?>!</p>
    <p>Tasks: <?= (int) count($tasks) ?></p>

    <?php if ($dbError !== "") : ?>
    <p class="error"><?php e($dbError); ?></p>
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
        <label>Keyword: <input type="text" name="keyword" value="<?php e($keyword); ?>"></label>
        <button type="submit">Filter</button>
    </form>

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
        switch ($task["priority"]) {
            case "high":
                $priority_class = "priority-high";
                break;
            case "medium":
                $priority_class = "priority-medium";
                break;
            case "low":
                $priority_class = "priority-low";
                break;
            default:
                $priority_class = "";
        }
        switch ($task["status"]) {
            case "pending":
                $status_label = "Pending";
                break;
            case "in_progress":
                $status_label = "In Progress";
                break;
            case "done":
                $status_label = "Done";
                break;
            default:
                $status_label = $task["status"];
        }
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
            <td><?php e($task["title"]); ?></td>
            <td class="<?php e($priority_class); ?>"><?php e(ucfirst($task["priority"])); ?></td>
            <td><?php e($status_label); ?></td>
            <td><?php e($due_display); ?></td>
            <td>
                <a href="task_edit.php?id=<?= (int) $task["id"] ?>">Edit</a>
                <a href="task_delete.php?id=<?= (int) $task["id"] ?>">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
