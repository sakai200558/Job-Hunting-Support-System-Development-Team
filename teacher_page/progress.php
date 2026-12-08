<?php
require_once __DIR__ . '/teacher_common.php';

$kw        = trim($_GET['kw'] ?? '');
$class     = trim($_GET['class'] ?? '');
$alertOnly = isset($_GET['alert']);

$classes = $pdo->query(
    "SELECT DISTINCT class_name FROM students
     WHERE class_name IS NOT NULL AND class_name <> '' ORDER BY class_name"
)->fetchAll(PDO::FETCH_COLUMN);

// 学生ごとに applications を集計(LEFT JOIN なので応募0件の学生も出る)
// needs_follow = 応募0件 or 最終更新が2週間以上前
$sql = "SELECT s.id, s.name, s.student_number, s.class_name,
               COUNT(a.id) AS app_count,
               COALESCE(SUM(CASE WHEN a.status = '内定' THEN 1 ELSE 0 END), 0) AS offer_count,
               MAX(a.updated_at) AS last_updated,
               (SELECT a2.status FROM applications a2
                 WHERE a2.student_id = s.id
                 ORDER BY a2.updated_at DESC, a2.id DESC LIMIT 1) AS latest_status,
               CASE WHEN COUNT(a.id) = 0
                      OR MAX(a.updated_at) <= datetime('now', '-14 days')
                    THEN 1 ELSE 0 END AS needs_follow
        FROM students s
        LEFT JOIN applications a ON a.student_id = s.id
        WHERE (:kw1 = '' OR s.name LIKE :kw2 OR s.student_number LIKE :kw2)
          AND (:cls1 = '' OR s.class_name = :cls2)
        GROUP BY s.id "
     . ($alertOnly ? "HAVING needs_follow = 1 " : "")
     . "ORDER BY needs_follow DESC, s.student_number";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':kw1' => $kw, ':kw2' => '%' . $kw . '%',
    ':cls1' => $class, ':cls2' => $class,
]);
$rows = $stmt->fetchAll();

$totalOffers = array_sum(array_column($rows, 'offer_count'));
$followCount = array_sum(array_column($rows, 'needs_follow'));

render_head('進捗一覧', 'progress');
?>
<h1>進捗一覧</h1>

<section class="summary">
  <div><strong><?= count($rows) ?></strong><span>表示中の学生</span></div>
  <div class="<?= $followCount ? 'warn' : '' ?>"><strong><?= (int)$followCount ?></strong><span>要フォロー</span></div>
  <div><strong><?= (int)$totalOffers ?></strong><span>内定件数</span></div>
</section>

<form method="get" class="filter">
  <label>検索
    <input type="search" name="kw" value="<?= h($kw) ?>" placeholder="氏名・学籍番号">
  </label>
  <label>クラス
    <select name="class">
      <option value="">すべて</option>
      <?php foreach ($classes as $c): ?>
        <option value="<?= h($c) ?>"<?= $c === $class ? ' selected' : '' ?>><?= h($c) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label class="check">
    <input type="checkbox" name="alert" value="1"<?= $alertOnly ? ' checked' : '' ?>>
    要フォローのみ
  </label>
  <button type="submit">絞り込む</button>
  <a class="reset" href="progress.php">リセット</a>
</form>

<?php if (!$rows): ?>
  <p class="empty">条件に合う学生がいません。検索ワードや絞り込みを変更してください。</p>
<?php else: ?>
<div class="table-scroll">
<table class="list">
  <thead>
    <tr>
      <th>学籍番号</th><th>氏名</th><th>クラス</th>
      <th class="num">応募数</th><th class="num">内定数</th>
      <th>最新ステータス</th><th>最終更新</th><th></th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr class="<?= $r['needs_follow'] ? 'follow' : '' ?>">
      <td><?= h($r['student_number']) ?></td>
      <td>
        <a href="student_detail.php?id=<?= (int)$r['id'] ?>"><?= h($r['name']) ?></a>
        <?php if ($r['needs_follow']): ?><span class="flag">要フォロー</span><?php endif; ?>
      </td>
      <td><?= h($r['class_name']) ?></td>
      <td class="num"><?= (int)$r['app_count'] ?></td>
      <td class="num"><?= (int)$r['offer_count'] ?></td>
      <td><?= status_badge($r['latest_status']) ?></td>
      <td><?= $r['last_updated'] ? h(substr($r['last_updated'], 0, 10)) : '—' ?></td>
      <td><a class="btn-sub" href="student_detail.php?id=<?= (int)$r['id'] ?>">詳細</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
<?php render_foot();