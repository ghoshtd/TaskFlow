<?php
require_once __DIR__ . "/config.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = "Enter a name, valid email, and password with at least 6 characters.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $_SESSION["user_id"] = (int)$pdo->lastInsertId();
            $_SESSION["user_name"] = $name;
            header("Location: dashboard.php");
            exit;
        } catch (PDOException $e) {
            $error = "That email is already registered. Please log in.";
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Create account | TaskFlow</title><link rel="stylesheet" href="style.css"></head>
<body class="auth-page"><main class="auth-card">
<a class="brand" href="index.php">✓ TaskFlow</a><h1>Create your account</h1>
<p class="muted">Organize your day, one task at a time.</p>
<?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" class="stack">
<label>Full name<input name="name" required maxlength="100" autocomplete="name"></label>
<label>Email address<input type="email" name="email" required autocomplete="email"></label>
<label>Password<input type="password" name="password" required minlength="6" autocomplete="new-password"></label>
<button class="btn full" type="submit">Create account</button>
</form><p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p>
</main></body></html>
