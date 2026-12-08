<?php
require_once __DIR__ . '/teacher_common.php';

$id = (int)($_GET['id'] ?? 0);

$st = $pdo->prepare('SELECT * FROM students WHERE id = ?');
$st->execute([$id]);
$student = $st->fetch();

if (!$student) {
    http_response_code(404);
    render_head('学生が見つかりません');
    echo '<p class="empty">該当する学生が見つかりません。<a href="progress.php">進捗一覧に戻る</a></p>';
    render_foot();
    exit;
}

// 応募企業
$st = $pdo->prepare('SELECT * FROM applications WHERE student_id = ? ORDER BY updated_at DESC, id DESC');
$st->execute([$id]);
$applications = $st->fetchAll();

// 選考メモ(この学生の全応募分を1回で取得し、応募IDごとにまとめる)
$st = $pdo->prepare(
    'SELECT m.application_id, m.memo, m.created_at
       FROM selection_memos m
       JOIN applications a ON a.id = m.application_id
      WHERE a.student_id = ?
      ORDER BY m.created_at DESC, m.id DESC'
);
$st->execute([$id]);
$memos = [];
foreach ($st->fetchAll() as $m) $memos[$m['application_id']][] = $m;

// 教員の指導記録
$st = $pdo->prepare(
    'SELECT n.note, n.created_at, u.username AS teacher_name
       FROM teacher_notes n
       JOIN users u ON u.id = n.teacher_id
      WHERE n.student_id = ?
      ORDER BY n.created_at DESC, n.id DESC'
);
$st->execute([$id]);
$notes = $st->fetchAll();

render_head($student['name'] . ' の詳細', 'progress');
?>
<p class="crumb"><a href="progress.php">進捗一覧</a> / <?= h($student['name']) ?></p>
<h1><?= h($student['name']) ?></h1>
<p class="meta">学籍番号 <?= h($student['student_number']) ?>　クラス <?= h($student['class_name']) ?></p>

<h2>応募企業(<?= count($applications) ?>件)</h2>
<?php if (!$applications): ?>
  <p class="empty">まだ応募企業が登録されていません。指導記録で声かけの内容を残せます。</p>
<?php else: ?>
  <?php foreach ($applications as $a): ?>
  <article class="company">
    <div class="company-head">
      <h3><?= h($a['company_name']) ?></h3>
      <?= status_badge($a['status']) ?>
    </div>
    <dl>
      <dt>志望職種</dt><dd><?= h($a['desired_job'] ?: '—') ?></dd>
      <dt>次回予定</dt>
      <dd>
        <?php if ($a['next_event_date']): ?>
          <?= h(EVENT_LABELS[$a['next_event_type']] ?? '予定') ?>
          <?= h(substr($a['next_event_date'], 0, 16)) ?>
        <?php else: ?>—<?php endif; ?>
      </dd>
      <dt>最終更新</dt><dd><?= h(substr((string)$a['updated_at'], 0, 10)) ?></dd>
    </dl>
    <?php if (!empty($memos[$a['id']])): ?>
      <ul class="memos">
        <?php foreach ($memos[$a['id']] as $m): ?>
          <li><time><?= h(substr($m['created_at'], 0, 10)) ?></time><?= nl2br(h($m['memo'])) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="muted">選考メモはまだありません。</p>
    <?php endif; ?>
  </article>
  <?php endforeach; ?>
<?php endif; ?>

<div class="section-head">
  <h2>指導記録(<?= count($notes) ?>件)</h2>
  <a class="btn" href="guid_records.php?student_id=<?= (int)$student['id'] ?>">指導記録を追加</a>
</div>
<?php if (!$notes): ?>
  <p class="empty">指導記録はまだありません。</p>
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