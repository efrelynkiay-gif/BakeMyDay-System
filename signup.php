<?php
require_once 'config.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = trim($_POST['full_name']); $un = trim($_POST['username']); $pw = $_POST['password'];
    if ($n === '' || $un === '' || strlen($pw) < 6) $err = 'Fill in all fields (password: 6+ characters).';
    else {
        $h = password_hash($pw, PASSWORD_DEFAULT);
        $s = $db->prepare("INSERT INTO users (full_name, username, password, role) VALUES (?,?,?,'customer')");
        $s->bind_param('sss', $n, $un, $h);
        if ($s->execute()) { header('Location: login.php'); exit; }
        $err = 'That username is already taken.';
    }
}
$title = 'Join us'; require 'header.php'; ?>
<h1>Join us</h1>
<?php if ($err) echo '<div class="msg">' . e($err) . '</div>'; ?>
<form method="post" class="form card">
  <label>Full name</label><input name="full_name" required>
  <label>Username</label><input name="username" required>
  <label>Password</label><input type="password" name="password" required>
  <p><button>Create account</button></p>
</form>
<?php require 'footer.php'; ?>
