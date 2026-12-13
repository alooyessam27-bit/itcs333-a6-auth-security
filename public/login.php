<?php
declare(strict_types=1);
// ITCS333 A6 starter — login page. See README rubric.
require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';
session_start();

// TODO: on POST validate CSRF, verify credentials (password_verify),
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_validate($_POST['csrf_token'] ?? null)) {
        exit('Invalid CSRF token');
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = user_find($username);

    if ($user === null || !password_verify($password, $user['password_hash'])) {
        exit('Invalid username or password');
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];

    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h1>Login</h1>
  <form method="post" action="login.php">
    <input type="hidden" name="csrf_token"
       value="<?php echo htmlspecialchars(csrf_token()); ?>">
    <label>Username <input name="username" required></label><br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Login</button>
  </form>
</body></html>
