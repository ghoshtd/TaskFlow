<?php
require_once __DIR__ . "/config.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";
    $stmt = $pdo->prepare("SELECT id,name,password FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = (int)$user["id"];
        $_SESSION["user_name"] = $user["name"];
        header("Location: dashboard.php");
        exit;
    }
    $error = "Incorrect email or password.";
}
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Log in | TaskFlow</title><link rel="stylesheet" href="style.css"></head>
<body class="auth-page"><main class="auth-card">
<a class="brand" href="index.php">✓ TaskFlow</a><h1>Welcome back</h1>
<p class="muted">Log in to manage your tasks.</p>
<?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" class="stack">
<label>Email address<input type="email" name="email" required autocomplete="email"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="btn full" type="submit">Log in</button>
</form><p class="auth-switch">New to TaskFlow? <a href="register.php">Create an account</a></p>
</main></body></html>
