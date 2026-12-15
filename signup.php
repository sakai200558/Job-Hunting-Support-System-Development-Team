<?php
require_once __DIR__ . '/auth.php';
$actor = auth_user();
if ($actor && $actor['role'] !== 'teacher') auth_redirect('home.php');
$pdo = auth_db();
$teacherCount = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'teacher'")->fetchColumn();
$canChooseRole = ($actor && $actor['role'] === 'teacher') || $teacherCount === 0;
$error = '';
$values = ['username' => '', 'role' => 'student', 'student_number' => '', 'name' => '', 'class_name' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    auth_check_csrf();
    foreach ($values as $key => $unused) $values[$key] = trim((string)($_POST[$key] ?? $values[$key]));
    if (!$canChooseRole) $values['role'] = 'student';
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['password_confirm'] ?? '');
    if (!preg_match('/\A[A-Za-z0-9_.-]{3,50}\z/', $values['username'])) $error = 'ユーザーIDは半角英数字と . _ - の3〜50文字にしてください。';
    elseif (!in_array($values['role'], ['student', 'teacher'], true)) $error = '登録区分が正しくありません。';
    elseif ($msg = auth_password_error($password)) $error = $msg;
    elseif ($password !== $confirm) $error = '確認用パスワードが一致しません。';
    elseif ($values['role'] === 'student' && ($values['student_number'] === '' || $values['name'] === '')) $error = '学生番号と氏名を入力してください。';
    elseif (strlen($values['student_number']) > 20 || strlen($values['name']) > 300 || strlen($values['class_name']) > 150) $error = '入力が長すぎます。';
    else {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, role) VALUES (:username, :hash, :role)');
            $stmt->execute([':username' => $values['username'], ':hash' => password_hash($password, PASSWORD_DEFAULT), ':role' => $values['role']]);
            $id = (int)$pdo->lastInsertId();
            if ($values['role'] === 'student') {
                $stmt = $pdo->prepare('INSERT INTO students (user_id, student_number, name, class_name) VALUES (:uid, :number, :name, :class)');
                $stmt->execute([':uid' => $id, ':number' => $values['student_number'], ':name' => $values['name'], ':class' => $values['class_name'] !== '' ? $values['class_name'] : null]);
            }
            $pdo->commit();
            auth_login(['id' => $id, 'username' => $values['username'], 'role' => $values['role']]);
            auth_redirect('home.php');
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = 'ユーザーIDまたは学生番号がすでに使われています。';
        }
    }
}
auth_page_start('新規登録');
?>
<section class="card narrow"><p class="lead">アカウントを作成します。</p>
<?php if ($error): ?><p class="alert error"><?= auth_h($error) ?></p><?php endif; ?>
<form method="post" class="form" id="signup-form"><input type="hidden" name="csrf_token" value="<?= auth_h(auth_csrf()) ?>">
<?php if ($canChooseRole): ?><label>登録区分<select name="role" id="role"><option value="student" <?= $values['role'] === 'student' ? 'selected' : '' ?>>学生</option><option value="teacher" <?= $values['role'] === 'teacher' ? 'selected' : '' ?>>先生</option></select></label><?php else: ?><input type="hidden" name="role" value="student"><p class="note">先生アカウントは先生の管理画面から作成してください。</p><?php endif; ?>
<label>ユーザーID<input name="username" value="<?= auth_h($values['username']) ?>" maxlength="50" autocomplete="username" required></label>
<div class="student-fields"><label>学生番号<input name="student_number" value="<?= auth_h($values['student_number']) ?>" maxlength="20"></label><label>氏名<input name="name" value="<?= auth_h($values['name']) ?>" maxlength="100"></label><label>クラス名（任意）<input name="class_name" value="<?= auth_h($values['class_name']) ?>" maxlength="50"></label></div>
<label>パスワード<input type="password" name="password" minlength="10" maxlength="20" autocomplete="new-password" required><small>英大文字・英小文字・数字を含む10〜20文字</small></label>
<label>パスワード（確認）<input type="password" name="password_confirm" minlength="10" maxlength="20" autocomplete="new-password" required></label>
<button class="button">登録する</button></form></section>
<?php if ($canChooseRole): ?><script>const roleSelect=document.getElementById('role');const studentFields=document.querySelector('.student-fields');function toggleStudentFields(){studentFields.hidden=roleSelect.value!=='student';}roleSelect.addEventListener('change',toggleStudentFields);toggleStudentFields();</script><?php endif; ?>
<?php auth_page_end(); ?>
