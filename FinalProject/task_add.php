<?php

declare(strict_types=1);

require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/config.php";

class TaskException extends RuntimeException
{
    public function __construct(string $message, int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}

$title = filter_input(INPUT_POST, "title", FILTER_SANITIZE_SPECIAL_CHARS) ?? "";
$description = filter_input(INPUT_POST, "description", FILTER_UNSAFE_RAW) ?? "";
$category_id = filter_input(INPUT_POST, "category_id", FILTER_VALIDATE_INT);
if ($category_id === false || $category_id === null) {
    $category_id = null;
}
$priority = filter_input(INPUT_POST, "priority", FILTER_SANITIZE_SPECIAL_CHARS) ?? "medium";
$status = filter_input(INPUT_POST, "status", FILTER_SANITIZE_SPECIAL_CHARS) ?? "pending";
$due_date = filter_input(INPUT_POST, "due_date", FILTER_SANITIZE_SPECIAL_CHARS) ?? "";
$errors = [];

$categories = [];
$categoryError = "";
$stmt = null;

try {
    $stmt = $pdo->prepare("SELECT id, name FROM categories ORDER BY name");
    $stmt->execute();
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Category list failed: " . $e->getMessage());
    $categoryError = "Could not load categories.";
} finally {
    $stmt = null;
}

if (filter_input(INPUT_SERVER, "REQUEST_METHOD") === "POST") {
    if (strlen($title) < 1 || strlen($title) > 200) {
        $errors["title"] = "Title must be 1–200 characters.";
    }

    if (!in_array($priority, ["low", "medium", "high"], true)) {
        $errors["priority"] = "Select a valid priority.";
    }

    if (!in_array($status, ["pending", "in_progress", "done"], true)) {
        $errors["status"] = "Select a valid status.";
    }

    if ($due_date !== "") {
        $due = DateTime::createFromFormat("Y-m-d", $due_date);
        if (!$due) {
            $errors["due_date"] = "Enter a valid due date.";
        }
    }

    if ($errors === []) {
        $saved = false;

        try {
            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO tasks (user_id, category_id, title, description, priority, status, due_date, created_at, updated_at)
                     VALUES (:uid, :cat, :title, :desc, :priority, :status, :due, NOW(), NOW())"
                );
                $stmt->execute([
                    "uid" => $_SESSION["user_id"],
                    "cat" => $category_id ?: null,
                    "title" => $title,
                    "desc" => $description,
                    "priority" => $priority,
                    "status" => $status,
                    "due" => $due_date ?: null
                ]);
                $saved = true;
            } catch (PDOException $e) {
                error_log("Task insert failed: " . $e->getMessage());
                throw new TaskException("Could not save task. Please try again.", 500, $e);
            }
        } catch (TaskException $e) {
            $errors["general"] = $e->getMessage();
        } finally {
            $stmt = null;
        }

        if ($saved) {
            header("Location: dashboard.php");
            exit;
        }
    }
}
?>
<?php require_once __DIR__ . "/includes/header.php"; ?>
<main>
    <h1>Add Task</h1>
    <?php if ($categoryError !== "") : ?>
    <p class="error"><?= htmlspecialchars($categoryError, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (isset($errors["general"])) : ?>
    <p class="error"><?= htmlspecialchars($errors["general"], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Title: <input type="text" name="title" value="<?= htmlspecialchars(string: $title, flags: ENT_QUOTES, encoding: 'UTF-8') ?>"></label>
        <?php if (isset($errors["title"])) : ?>
        <p class="error"><?= htmlspecialchars($errors["title"], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <label>Description: <textarea name="description" rows="5"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea></label>
        <label>Category:
            <select name="category_id">
                <option value="">None</option>
                <?php foreach ($categories as $category) : ?>
                <option value="<?= (int) $category["id"] ?>" <?= $category_id === (int) $category["id"] ? "selected" : "" ?>><?= htmlspecialchars($category["name"], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Priority:
            <select name="priority">
                <option value="low" <?= $priority === "low" ? "selected" : "" ?>>Low</option>
                <option value="medium" <?= $priority === "medium" ? "selected" : "" ?>>Medium</option>
                <option value="high" <?= $priority === "high" ? "selected" : "" ?>>High</option>
            </select>
        </label>
        <?php if (isset($errors["priority"])) : ?>
        <p class="error"><?= htmlspecialchars($errors["priority"], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <label>Status:
            <select name="status">
                <option value="pending" <?= $status === "pending" ? "selected" : "" ?>>Pending</option>
                <option value="in_progress" <?= $status === "in_progress" ? "selected" : "" ?>>In Progress</option>
                <option value="done" <?= $status === "done" ? "selected" : "" ?>>Done</option>
            </select>
        </label>
        <?php if (isset($errors["status"])) : ?>
        <p class="error"><?= htmlspecialchars($errors["status"], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <label>Due Date: <input type="date" name="due_date" value="<?= htmlspecialchars($due_date, ENT_QUOTES, 'UTF-8') ?>"></label>
        <?php if (isset($errors["due_date"])) : ?>
        <p class="error"><?= htmlspecialchars($errors["due_date"], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <button type="submit">Add Task</button>
    </form>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
