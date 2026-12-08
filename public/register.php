<?php
declare(strict_types=1);
// ITCS333 A6 starter - registration page. See README rubric.
require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';
session_start();

// TODO: on POST validate CSRF + fields, create the user with a HASHED password,
//       then redirect to login.php. On GET render the form (include a CSRF token field).
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : null;

    if (!csrf_validate($token)) {
        http_response_code(403);
        echo 'Invalid CSRF token.';
        exit;
    }

    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        http_response_code(400);
        $error = 'Username and password are required.';
    } elseif (!user_create($username, $password)) {
        http_response_code(400);
        $error = 'Could not register user.';
    } else {
        header('Location: login.php', true, 302);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Register</title></head>
<body>
  <h1>Register</h1>
  <?php if ($error !== null): ?>
    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
  <?php endif; ?>
  <form method="post" action="register.php">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
    <label>Username <input name="username" required></label><br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Register</button>
  </form>
</body>
</html>