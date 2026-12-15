<?php
require_once __DIR__ . '/auth.php';
$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    auth_check_csrf();
    if (($_POST['action'] ?? '') === 'logout') { auth_logout(); auth_redirect('login.php'); }
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    try {
        $stmt = auth_db()->prepare('SELECT id, username, password_hash, role FROM users WHERE username = :username');
        $stmt->execute([':username' => $username]);
        $row = $stmt->fetch();
        if ($row && password_verify($password, $row['password_hash'])) { auth_login($row); auth_redirect('home.php'); }
        $error = 'ユーザーIDまたはパスワードが違います。';
    } catch (Throwable $e) { $error = 'データベースに接続できません。管理者に確認してください。'; }
} elseif (auth_user()) { auth_redirect('home.php'); }
auth_page_start('ログイン');
?>
<section class="card narrow"><p class="lead">登録したユーザーIDとパスワードを入力してください。</p>
<?php if ($error): ?><p class="alert error"><?= auth_h($error) ?></p><?php endif; ?>
<form method="post" class="form"><input type="hidden" name="csrf_token" value="<?= auth_h(auth_csrf()) ?>">
<label>ユーザーID<input name="username" value="<?= auth_h($username) ?>" maxlength="50" autocomplete="username" required></label>
<label>パスワード<input type="password" name="password" autocomplete="current-password" required></label>
<button class="button">ログイン</button></form><p class="form-foot">アカウントがない場合は <a href="signup.php">新規登録</a></p></section>
<?php auth_page_end(); ?>
