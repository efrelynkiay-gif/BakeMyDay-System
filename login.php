<?php
require_once 'config.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = $db->prepare('SELECT * FROM users WHERE username=?');
    $s->bind_param('s', $_POST['username']); $s->execute();
    $u = $s->get_result()->fetch_assoc(); $pw = $_POST['password'] ?? '';
    // bcrypt for new accounts, SHA-256 for the sample demo accounts
    $ok = $u && (str_starts_with($u['password'], '$2y$') ? password_verify($pw, $u['password'])
                                                        : hash_equals($u['password'], hash('sha256', $pw)));
    if ($ok) {
        session_regenerate_id(true); unset($u['password']); $_SESSION['user'] = $u;
        header('Location: ' . (in_array($u['role'], ['admin','staff']) ? 'staff.php' : 'menu.php')); exit;
    }
    $err = 'Invalid username or password.';
}
$title = 'Log in'; require 'header.php'; ?>
<h1>Log in</h1>
<?php if (isset($_GET['need'])) echo '<div class="msg">Please log in to place your order.</div>'; if ($err) echo '<div class="msg">' . e($err) . '</div>'; ?>
<form method="post" class="form card">
  <label>Username</label><input name="username" required>
  <label>Password</label><input type="password" name="password" required>
  <p><button>Log in</button></p><p class="muted">No account? <a href="signup.php">Sign up</a></p>
</form>
<?php require 'footer.php'; ?>
