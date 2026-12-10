<?php
require_once __DIR__ . "/auth.php";
require_login();

$userId = (int)$_SESSION["user_id"];
$filter = $_GET["filter"] ?? "all";
$allowed = ["all", "pending", "completed"];
if (!in_array($filter, $allowed, true)) $filter = "all";

$sql = "SELECT * FROM tasks WHERE user_id = ?";
$params = [$userId];
if ($filter !== "all") {
    $sql .= " AND status = ?";
    $params[] = $filter;
}
$sql .= " ORDER BY CASE WHEN status='pending' THEN 0 ELSE 1 END, due_date IS NULL, due_date ASC, created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();

$countStmt = $pdo->prepare("SELECT
 COUNT(*) AS total,
 SUM(status='pending') AS pending,
 SUM(status='completed') AS completed
 FROM tasks WHERE user_id=?");
$countStmt->execute([$userId]);
$counts = $countStmt->fetch();
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard | TaskFlow</title><link rel="stylesheet" href="style.css"></head>
<body>
<header class="topbar"><a class="brand" href="dashboard.php">✓ TaskFlow</a>
<div class="top-actions"><span class="welcome">Hi, <?= h($_SESSION["user_name"] ?? "there") ?></span><a class="text-link" href="logout.php">Log out</a></div></header>
<main class="container">
<section class="page-heading"><div><p class="eyebrow">YOUR WORKSPACE</p><h1>My tasks</h1><p class="muted">A little progress each day adds up.</p></div>
<a class="btn" href="task_form.php">＋ Add new task</a></section>

<section class="stats">
<div class="stat-card"><span>Total tasks</span><strong><?= (int)$counts["total"] ?></strong></div>
<div class="stat-card"><span>Pending</span><strong><?= (int)$counts["pending"] ?></strong></div>
<div class="stat-card"><span>Completed</span><strong><?= (int)$counts["completed"] ?></strong></div>
</section>

<div class="toolbar"><h2>Task list</h2><nav class="filters">
<a class="<?= $filter==='all'?'active':'' ?>" href="dashboard.php?filter=all">All</a>
<a class="<?= $filter==='pending'?'active':'' ?>" href="dashboard.php?filter=pending">Pending</a>
<a class="<?= $filter==='completed'?'active':'' ?>" href="dashboard.php?filter=completed">Completed</a>
</nav></div>

<?php if (!$tasks): ?>
<div class="empty-state"><div class="empty-icon">✓</div><h3>No tasks here yet</h3><p class="muted">Add a task to get started.</p><a class="btn" href="task_form.php">Create your first task</a></div>
<?php else: ?>
<section class="task-list">
<?php foreach ($tasks as $task): ?>
<article class="task-card <?= $task["status"]==="completed"?"is-complete":"" ?>">
<div class="task-main">
<form action="toggle_task.php" method="post" class="toggle-form">
<input type="hidden" name="id" value="<?= (int)$task["id"] ?>">
<button class="check-btn" type="submit" aria-label="Toggle task status"><?= $task["status"]==="completed"?"✓":"" ?></button>
</form>
<div class="task-copy"><h3><?= h($task["title"]) ?></h3>
<?php if ($task["description"]): ?><p><?= nl2br(h($task["description"])) ?></p><?php endif; ?>
<?php if ($task["due_date"]): ?><small>Due: <?= h(date("d M Y", strtotime($task["due_date"]))) ?></small><?php endif; ?>
</div></div>
<div class="task-actions"><span class="status <?= $task["status"] ?>"><?= ucfirst($task["status"]) ?></span>
<a href="task_form.php?id=<?= (int)$task["id"] ?>">Edit</a>
<form action="delete_task.php" method="post" onsubmit="return confirm('Delete this task?');">
<input type="hidden" name="id" value="<?= (int)$task["id"] ?>"><button class="delete-link" type="submit">Delete</button>
</form></div>
</article>
<?php endforeach; ?>
</section>
<?php endif; ?>
</main>
<script src="script.js"></script></body></html>
