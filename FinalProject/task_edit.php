<?php

//declare(strict_types=1);

require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/config.php";

$task_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($task_id === false || $task_id === null) {
    header("Location: dashboard.php");
    exit;
}

$task = null;
$stmt = null;

try {
    $stmt = $pdo->prepare("SELECT id, category_id, title, description, priority, status, due_date FROM tasks WHERE id = :id AND user_id = :uid");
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

$title = $task["title"];
$description = $task["description"];
if ($description === null) {
    $description = "";
}
$category_id = $task["category_id"] !== null ? (int) $task["category_id"] : null;
$priority = $task["priority"];
$status = $task["status"];
$due_date = $task["due_date"];
if ($due_date === null) {
    $due_date = "";
}
$errors = [];

$categories = [];
$categoryError = "";
$stmt = null;

try {
    $stmt = $pdo->prepare("SELECT id, name FROM categories");
    $stmt->execute();
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Category list failed: " . $e->getMessage());
    $categoryError = "Could not load categories.";
} finally {
    $stmt = null;
}

if (filter_input(INPUT_SERVER, "REQUEST_METHOD") === "POST") {
    $title = filter_input(INPUT_POST, "title", FILTER_SANITIZE_SPECIAL_CHARS);
    if ($title === null) {
        $title = "";
    }
    $description = filter_input(INPUT_POST, "description", FILTER_UNSAFE_RAW);
    if ($description === null) {
        $description = "";
    }
    $category_id = filter_input(INPUT_POST, "category_id", FILTER_VALIDATE_INT);
    if ($category_id === false || $category_id === null) {
        $category_id = null;
    }
    $priority = filter_input(INPUT_POST, "priority", FILTER_SANITIZE_SPECIAL_CHARS);
    if ($priority === null) {
        $priority = "";
    }
    $status = filter_input(INPUT_POST, "status", FILTER_SANITIZE_SPECIAL_CHARS);
    if ($status === null) {
        $status = "";
    }
    $due_date = filter_input(INPUT_POST, "due_date", FILTER_SANITIZE_SPECIAL_CHARS);
    if ($due_date === null) {
        $due_date = "";
    }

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
            $stmt = $pdo->prepare(
                "UPDATE tasks
                 SET category_id = :cat, title = :title, description = :desc,
                     priority = :priority, status = :status, due_date = :due,
                     updated_at = NOW()
                 WHERE id = :id AND user_id = :uid"
            );
            $stmt->execute([
                "cat" => $category_id ?: null,
                "title" => $title,
                "desc" => $description,
                "priority" => $priority,
                "status" => $status,
                "due" => $due_date ?: null,
                "id" => $task_id,
                "uid" => $_SESSION["user_id"]
            ]);

            $count = $stmt->rowCount();

            $saved = true;
        } catch (PDOException $e) {
            error_log("Task update failed: " . $e->getMessage());
            $errors["general"] = "Could not update task. Please try again.";
        } catch (RuntimeException $e) {
            error_log("Task update failed: " . $e->getMessage());
            $errors["general"] = "Could not update task. Please try again.";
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
    <h1>Edit Task</h1>
    <?php if ($categoryError !== "") : ?>
    <p class="error"><?php e($categoryError); ?></p>
    <?php endif; ?>
    <?php if (isset($errors["general"])) : ?>
    <p class="error"><?php e($errors["general"]); ?></p>
    <?php endif; ?>
    <form method="post" action="task_edit.php?id=<?= (int) $task_id ?>">
        <label>Title: <input type="text" name="title" value="<?php e($title); ?>"></label>
        <?php if (isset($errors["title"])) : ?>
        <p class="error"><?php e($errors["title"]); ?></p>
        <?php endif; ?>
        <label>Description: <textarea name="description" rows="5"><?php e($description); ?></textarea></label>
        <label>Category:
            <select name="category_id">
                <option value="">None</option>
                <?php foreach ($categories as $category) : ?>
                <option value="<?= (int) $category["id"] ?>" <?= $category_id === (int) $category["id"] ? "selected" : "" ?>><?php e($category["name"]); ?></option>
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
        <p class="error"><?php e($errors["priority"]); ?></p>
        <?php endif; ?>
        <label>Status:
            <select name="status">
                <option value="pending" <?= $status === "pending" ? "selected" : "" ?>>Pending</option>
                <option value="in_progress" <?= $status === "in_progress" ? "selected" : "" ?>>In Progress</option>
                <option value="done" <?= $status === "done" ? "selected" : "" ?>>Done</option>
            </select>
        </label>
        <?php if (isset($errors["status"])) : ?>
        <p class="error"><?php e($errors["status"]); ?></p>
        <?php endif; ?>
        <label>Due Date: <input type="date" name="due_date" value="<?php e($due_date); ?>"></label>
        <?php if (isset($errors["due_date"])) : ?>
        <p class="error"><?php e($errors["due_date"]); ?></p>
        <?php endif; ?>
        <button type="submit">Update Task</button>
    </form>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
