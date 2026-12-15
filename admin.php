<?php
require_once __DIR__ . '/auth.php';
$teacher = auth_require_teacher();
$pdo = auth_db();
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    auth_check_csrf();
    $action = (string)($_POST['action'] ?? '');
    try {
        if ($action === 'create') {
            $username = trim((string)($_POST['username'] ?? ''));
            $role = (string)($_POST['role'] ?? 'student');
            $password = (string)($_POST['password'] ?? '');
            $number = trim((string)($_POST['student_number'] ?? ''));
            $name = trim((string)($_POST['name'] ?? ''));
            $className = trim((string)($_POST['class_name'] ?? ''));
            if (!preg_match('/\A[A-Za-z0-9_.-]{3,50}\z/', $username)) $error = 'ユーザーIDは半角英数字と . _ - の3〜50文字にしてください。';
            elseif (!in_array($role, ['student', 'teacher'], true)) $error = '登録区分が正しくありません。';
            elseif ($msg = auth_password_error($password)) $error = $msg;
            elseif ($role === 'student' && ($number === '' || $name === '')) $error = '学生番号と氏名を入力してください。';
            else {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, role) VALUES (:username, :hash, :role)');
                $stmt->execute([':username' => $username, ':hash' => password_hash($password, PASSWORD_DEFAULT), ':role' => $role]);
                $id = (int)$pdo->lastInsertId();
                if ($role === 'student') {
                    $stmt = $pdo->prepare('INSERT INTO students (user_id, student_number, name, class_name) VALUES (:id, :number, :name, :class)');
                    $stmt->execute([':id' => $id, ':number' => $number, ':name' => $name, ':class' => $className !== '' ? $className : null]);
                }
                $pdo->commit();
                $success = 'アカウントを作成しました。';
            }
        } elseif ($action === 'reset_password') {
            $id = (int)($_POST['user_id'] ?? 0);
            $password = (string)($_POST['new_password'] ?? '');
            if ($id <= 0 || $id === (int)$teacher['id']) $error = '自分以外の有効なユーザーを選んでください。';
            elseif ($msg = auth_password_error($password)) $error = $msg;
            else {
                $stmt = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
                $stmt->execute([':hash' => password_hash($password, PASSWORD_DEFAULT), ':id' => $id]);
                $success = $stmt->rowCount() ? 'パスワードを再設定しました。' : '対象ユーザーが見つかりません。';
            }
        } else { $error = '操作を判別できませんでした。'; }
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $error = 'ユーザーIDまたは学生番号がすでに使われています。';
    }
}
$accounts = $pdo->query('SELECT u.id, u.username, u.role, u.created_at, s.student_number, s.name, s.class_name FROM users u LEFT JOIN students s ON s.user_id = u.id ORDER BY u.id')->fetchAll();
auth_page_start('管理画面');
?>
<?php if ($error): ?><p class="alert error"><?= auth_h($error) ?></p><?php endif; ?><?php if ($success): ?><p class="alert success"><?= auth_h($success) ?></p><?php endif; ?>
<section class="card"><h2>アカウントを追加</h2><form method="post" class="form grid-form" id="admin-create"><input type="hidden" name="csrf_token" value="<?= auth_h(auth_csrf()) ?>"><input type="hidden" name="action" value="create">
<label>登録区分<select name="role" id="admin-role"><option value="student">学生</option><option value="teacher">先生</option></select></label><label>ユーザーID<input name="username" maxlength="50" required></label>
<label>初期パスワード<input type="password" name="password" minlength="10" maxlength="20" required><small>英大文字・英小文字・数字を含む10〜20文字</small></label>
<div class="student-fields"><label>学生番号<input name="student_number" maxlength="20"></label><label>氏名<input name="name" maxlength="100"></label><label>クラス名（任意）<input name="class_name" maxlength="50"></label></div><button class="button">アカウントを作成</button></form></section>
<section class="card"><h2>登録ユーザー <span class="count"><?= count($accounts) ?></span></h2><div class="table-wrap"><table><thead><tr><th>ID</th><th>区分</th><th>ユーザーID</th><th>学生番号・氏名</th><th>クラス</th><th>登録日時</th><th>パスワード再設定</th></tr></thead><tbody>
<?php foreach ($accounts as $account): ?><tr><td><?= (int)$account['id'] ?></td><td><?= $account['role'] === 'teacher' ? '先生' : '学生' ?></td><td><?= auth_h($account['username']) ?></td><td><?= auth_h(trim(($account['student_number'] ?? '') . ' ' . ($account['name'] ?? ''))) ?></td><td><?= auth_h($account['class_name'] ?? '') ?></td><td><?= auth_h($account['created_at']) ?></td><td><?php if ((int)$account['id'] !== (int)$teacher['id']): ?><form method="post" class="reset-form"><input type="hidden" name="csrf_token" value="<?= auth_h(auth_csrf()) ?>"><input type="hidden" name="action" value="reset_password"><input type="hidden" name="user_id" value="<?= (int)$account['id'] ?>"><input type="password" name="new_password" placeholder="新しいパスワード" minlength="10" maxlength="20" required><button class="button small">再設定</button></form><?php else: ?>自分のパスワードはプロフィールから変更<?php endif; ?></td></tr><?php endforeach; ?>
<?php if (!$accounts): ?><tr><td colspan="7">ユーザーが登録されていません。</td></tr><?php endif; ?></tbody></table></div><p class="note">この画面ではアカウントの追加とパスワード再設定ができます。</p></section>
<script>const roleSelect=document.getElementById('admin-role');const studentFields=document.querySelector('#admin-create .student-fields');function toggleStudentFields(){const isStudent=roleSelect.value==='student';studentFields.hidden=!isStudent;studentFields.querySelectorAll('input').forEach((input,index)=>input.required=isStudent&&index<2);}roleSelect.addEventListener('change',toggleStudentFields);toggleStudentFields();</script>
<?php auth_page_end(); ?>
