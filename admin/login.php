<?php
require_once dirname(__DIR__) . '/config/db.php';

$error = '';
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $error = 'Session expired — try again.';
    } else {
        $stmt = db()->prepare('SELECT * FROM admin_users WHERE username = ?');
        $stmt->execute([trim((string)$_POST['username'] ?? '')]);
        $user = $stmt->fetch();
        if ($user && password_verify((string)($_POST['password'] ?? ''), $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = $user['id'];
            $_SESSION['admin_name'] = $user['username'];
            header('Location: index.php');
            exit;
        }
        $error = 'Incorrect username or password.';
    }
}
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Staff login — NorthPoint</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="np-login-body">
  <div class="np-login-card">
    <h1 class="np-h2">Staff login</h1>
    <p class="np-tert mb-4">NorthPoint inquiry dashboard</p>
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="np-label" for="u">Username</label>
        <input class="np-input" id="u" name="username" required autofocus>
      </div>
      <div class="mb-4">
        <label class="np-label" for="p">Password</label>
        <input class="np-input" id="p" name="password" type="password" required>
      </div>
      <button class="btn np-btn-solid w-100" type="submit">Log in</button>
    </form>
  </div>
</body></html>
