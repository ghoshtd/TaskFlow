<?php
require_once __DIR__ . "/auth.php";
require_login();
$userId = (int)$_SESSION["user_id"];
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$task = ["title"=>"", "description"=>"", "due_date"=>""];
$isEdit = false;
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id=? AND user_id=?");
    $stmt->execute([$id, $userId]);
    $found = $stmt->fetch();
    if (!$found) { http_response_code(404); die("Task not found."); }
    $task = $found; $isEdit = true;
}
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $dueDate = trim($_POST["due_date"] ?? "");
    if ($title === "" || strlen($title) > 180) {
        $error = "Task title is required and must be 180 characters or fewer.";
    } elseif ($dueDate !== "" && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dueDate)) {
        $error = "Please enter a valid due date.";
    } else {
        if ($isEdit) {
            $stmt = $pdo->prepare("UPDATE tasks SET title=?, description=?, due_date=? WHERE id=? AND user_id=?");
            $stmt->execute([$title, $description, $dueDate ?: null, $id, $userId]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO tasks (user_id,title,description,due_date) VALUES (?,?,?,?)");
            $stmt->execute([$userId, $title, $description, $dueDate ?: null]);
        }
        header("Location: dashboard.php"); exit;
    }
    $task = ["title"=>$title, "description"=>$description, "due_date"=>$dueDate];
}
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $isEdit?"Edit":"Add" ?> task | TaskFlow</title><link rel="stylesheet" href="style.css"></head>
<body><header class="topbar"><a class="brand" href="dashboard.php">✓ TaskFlow</a><a class="text-link" href="logout.php">Log out</a></header>
<main class="form-container"><a class="back-link" href="dashboard.php">← Back to tasks</a>
<section class="form-card"><p class="eyebrow">TASK DETAILS</p><h1><?= $isEdit?"Edit task":"Create a task" ?></h1>
<?php if ($error): ?><div class="alert"><?= h($error) ?></div><?php endif; ?>
<form method="post" class="stack" id="taskForm">
<label>Task title <input name="title" maxlength="180" required value="<?= h($task["title"]) ?>" placeholder="e.g. Finish web engineering assignment"></label>
<label>Description <textarea name="description" rows="4" placeholder="Add some details (optional)"><?= h($task["description"]) ?></textarea></label>
<label>Due date <input type="date" name="due_date" value="<?= h($task["due_date"]) ?>"></label>
<div class="form-buttons"><button class="btn" type="submit"><?= $isEdit?"Save changes":"Add task" ?></button><a class="cancel-link" href="dashboard.php">Cancel</a></div>
</form></section></main><script src="script.js"></script></body></html>
