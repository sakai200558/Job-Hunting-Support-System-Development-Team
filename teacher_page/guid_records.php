<?php
require_once __DIR__ . '/teacher_common.php';

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));

$studentId = (int)($_GET['student_id'] ?? $_POST['student_id'] ?? 0);
$st = $pdo->prepare('SELECT id, name, student_number, class_name FROM students WHERE id = ?');
$st->execute([$studentId]);
$student = $st->fetch();

if (!$student) {
    http_response_code(404);
    render_head('学生が見つかりません');
    echo '<p class="empty">学生が指定されていません。<a href="progress.php">進捗一覧から選び直してください</a></p>';
    render_foot();
    exit;
}

$error = '';
$note  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $note = trim($_POST['note'] ?? '');
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $error = '画面の有効期限が切れました。もう一度送信してください。';
    } elseif ($note === '') {
        $error = '指導内容を入力してください。';
    } elseif (mb_strlen($note) > 2000) {
        $error = '指導内容は2000文字以内で入力してください。';
    } else {
        $ins = $pdo->prepare('INSERT INTO teacher_notes (student_id, teacher_id, note) VALUES (?, ?, ?)');
        $ins->execute([$studentId, $_SESSION['user_id'], $note]);
        header('Location: guid_records.php?student_id=' . $studentId . '&saved=1');
        exit;
    }
}

$st = $pdo->prepare(
    'SELECT n.note, n.created_at, u.username AS teacher_name
       FROM teacher_notes n JOIN users u ON u.id = n.teacher_id
      WHERE n.student_id = ?
      ORDER BY n.created_at DESC, n.id DESC'
);
$st->execute([$studentId]);
$notes = $st->fetchAll();

render_head($student['name'] . ' の指導記録', 'progress');
?>
<p class="crumb">
  <a href="progress.php">進捗一覧</a> /
  <a href="student_detail.php?id=<?= (int)$student['id'] ?>"><?= h($student['name']) ?></a> / 指導記録
</p>
<h1>指導記録</h1>
<p class="meta"><?= h($student['name']) ?>(<?= h($student['student_number']) ?>・<?= h($student['class_name']) ?>)</p>

<?php if (isset($_GET['saved'])): ?><p class="notice ok">指導記録を保存しました。</p><?php endif; ?>
<?php if ($error): ?><p class="notice err"><?= h($error) ?></p><?php endif; ?>

<form method="post" class="note-form">
  <input type="hidden" name="student_id" value="<?= (int)$student['id'] ?>">
  <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
  <label for="note">指導内容</label>
  <textarea id="note" name="note" rows="6" maxlength="2000" required
            placeholder="例:一次面接の振り返りを確認。志望動機を具体的にするよう助言した。"><?= h($note) ?></textarea>
  <div class="form-actions">
    <button type="submit">記録を保存</button>
    <a class="reset" href="student_detail.php?id=<?= (int)$student['id'] ?>">学生詳細に戻る</a>
  </div>
</form>

<h2>これまでの記録(<?= count($notes) ?>件)</h2>
<?php if (!$notes): ?>
  <p class="empty">指導記録はまだありません。上のフォームから最初の記録を追加できます。</p>
<?php else: ?>
  <ul class="notes">
    <?php foreach ($notes as $n): ?>
      <li>
        <div class="note-meta"><time><?= h(substr($n['created_at'], 0, 16)) ?></time><?= h($n['teacher_name']) ?></div>
        <p><?= nl2br(h($n['note'])) ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
<?php render_foot();