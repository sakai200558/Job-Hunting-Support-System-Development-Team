<?php
require_once __DIR__ . '/auth.php';
$user = auth_require_login();
$pdo = auth_db();
$error = '';
$success = '';
$stmt = $pdo->prepare('SELECT u.username, u.password_hash, s.student_number, s.name, s.class_name FROM users u LEFT JOIN students s ON s.user_id = u.id WHERE u.id = :id');
$stmt->execute([':id' => $user['id']]);
$current = $stmt->fetch();
if (!$current) { auth_logout(); auth_redirect('login.php'); }
$values = ['username' => $current['username'], 'student_number' => $current['student_number'] ?? '', 'name' => $current['name'] ?? '', 'class_name' => $current['class_name'] ?? ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    auth_check_csrf();
    foreach ($values as $key => $unused) $values[$key] = trim((string)($_POST[$key] ?? ''));
    $oldPassword = (string)($_POST['current_password'] ?? '');
    $newPassword = (string)($_POST['new_password'] ?? '');
    $confirm = (string)($_POST['password_confirm'] ?? '');
    if (!preg_match('/\A[A-Za-z0-9_.-]{3,50}\z/', $values['username'])) $error = 'ユーザーIDは半角英数字と . _ - の3〜50文字にしてください。';
    elseif (!password_verify($oldPassword, $current['password_hash'])) $error = '現在のパスワードが違います。';
    elseif ($user['role'] === 'student' && ($values['student_number'] === '' || $values['name'] === '')) $error = '学生番号と氏名を入力してください。';
    elseif ($newPassword !== '' && ($msg = auth_password_error($newPassword))) $error = $msg;
    elseif ($newPassword !== '' && $newPassword !== $confirm) $error = '新しいパスワードが一致しません。';
    else {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('UPDATE users SET username = :username WHERE id = :id');
            $stmt->execute([':username' => $values['username'], ':id' => $user['id']]);
            if ($newPassword !== '') {
                $stmt = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
                $stmt->execute([':hash' => password_hash($newPassword, PASSWORD_DEFAULT), ':id' => $user['id']]);
            }
            if ($user['role'] === 'student') {
                $stmt = $pdo->prepare('UPDATE students SET student_number = :number, name = :name, class_name = :class WHERE user_id = :id');
                $stmt->execute([':number' => $values['student_number'], ':name' => $values['name'], ':class' => $values['class_name'] !== '' ? $values['class_name'] : null, ':id' => $user['id']]);
            }
            $pdo->commit();
            $_SESSION['user']['username'] = $values['username'];
            $success = 'プロフィールを更新しました。';
            $stmt = $pdo->prepare('SELECT u.username, u.password_hash, s.student_number, s.name, s.class_name FROM users u LEFT JOIN students s ON s.user_id = u.id WHERE u.id = :id');
            $stmt->execute([':id' => $user['id']]);
            $current = $stmt->fetch();
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = 'ユーザーIDまたは学生番号がすでに使われています。';
        }
    }
}
auth_page_start('ユーザー情報編集');
?>
<section class="card narrow">
<?php if ($error): ?><p class="alert error"><?= auth_h($error) ?></p><?php endif; ?><?php if ($success): ?><p class="alert success"><?= auth_h($success) ?></p><?php endif; ?>
<form method="post" class="form"><input type="hidden" name="csrf_token" value="<?= auth_h(auth_csrf()) ?>">
<label>ユーザーID<input name="username" value="<?= auth_h($values['username']) ?>" maxlength="50" required></label>
<p class="note">権限：<?= $user['role'] === 'teacher' ? '先生' : '学生' ?></p>
<?php if ($user['role'] === 'student'): ?><label>学生番号<input name="student_number" value="<?= auth_h($values['student_number']) ?>" maxlength="20" required></label><label>氏名<input name="name" value="<?= auth_h($values['name']) ?>" maxlength="100" required></label><label>クラス名（任意）<input name="class_name" value="<?= auth_h($values['class_name']) ?>" maxlength="50"></label><?php else: ?><p class="note">先生の氏名欄はテーブル定義にないため保存されません。</p><?php endif; ?>
<hr><label>現在のパスワード（保存時に必要）<input type="password" name="current_password" autocomplete="current-password" required></label>
<label>新しいパスワード（変更する場合のみ）<input type="password" name="new_password" minlength="10" maxlength="20" autocomplete="new-password"><small>英大文字・英小文字・数字を含む10〜20文字</small></label>
<label>新しいパスワード（確認）<input type="password" name="password_confirm" minlength="10" maxlength="20" autocomplete="new-password"></label>
<button class="button">変更を保存</button></form></section>
<?php auth_page_end(); ?>
