<?php
require_once __DIR__ . "/auth.php";
require_login();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $pdo->prepare("UPDATE tasks SET status = IF(status='pending','completed','pending') WHERE id=? AND user_id=?");
        $stmt->execute([$id, (int)$_SESSION["user_id"]]);
    }
}
header("Location: dashboard.php"); exit;
