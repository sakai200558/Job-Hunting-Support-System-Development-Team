<?php
// ============================================================
// home.php ホーム画面
// ・未ログインならlogin.phpへ遷移
// ・次回予定が最も近い企業（企業名・予定日時）を表示
// ・志望企業一覧(companies.php)／選考メモ一覧(activ_memos.php)へのボタン
// ============================================================
session_start();
date_default_timezone_set('Asia/Tokyo');

// ---- ログイン確認 ----
// ※ログイン処理側で $_SESSION['user_id'] と $_SESSION['role'] を保存している前提
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int)$_SESSION['user_id'];
$role   = $_SESSION['role'] ?? '';

// ---- DB接続（SQLite） ----
// ※DBファイルの場所はチームの配置に合わせて変更してください
const DB_PATH = __DIR__ . '/database.db';

try {
    $pdo = new PDO('sqlite:' . DB_PATH);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
} catch (PDOException $e) {
    http_response_code(500);
    exit('データベースに接続できませんでした。');
}

// ---- ユーザー名取得 ----
$displayName = '';
if ($role === 'student') {
    $stmt = $pdo->prepare('SELECT name FROM students WHERE user_id = :uid');
    $stmt->execute([':uid' => $userId]);
    $displayName = $stmt->fetchColumn() ?: '';
}
if ($displayName === '') {
    $stmt = $pdo->prepare('SELECT username FROM users WHERE id = :uid');
    $stmt->execute([':uid' => $userId]);
    $displayName = $stmt->fetchColumn() ?: '';
}

// ---- 次回予定が最も近い企業を取得（学生のみ） ----
// 現在時刻以降で、日時が一番早い1件。不採用・辞退の企業は除外。
$nextEvent = null;
if ($role === 'student') {
    $now = date('Y-m-d H:i:s');
    $sql = "
        SELECT a.company_name, a.next_event_type, a.next_event_date
        FROM applications a
        INNER JOIN students s ON s.id = a.student_id
        WHERE s.user_id = :uid
          AND a.next_event_date IS NOT NULL
          AND a.next_event_date >= :now
          AND a.status NOT IN ('不採用', '辞退')
        ORDER BY a.next_event_date ASC
        LIMIT 1
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':uid' => $userId, ':now' => $now]);
    $nextEvent = $stmt->fetch() ?: null;
}

// ---- 表示用の整形 ----
$eventTypeLabels = [
    'INTERVIEW' => '面接',
    'DOCUMENT'  => '書類提出',
    'OTHER'     => 'その他',
];
$weekdays = ['日', '月', '火', '水', '木', '金', '土'];

$eventDateText = '';
$daysLeftText  = '';
if ($nextEvent) {
    $ts = strtotime($nextEvent['next_event_date']);
    $eventDateText = date('Y年n月j日', $ts) . '（' . $weekdays[(int)date('w', $ts)] . '）' . date('H:i', $ts);

    $daysLeft = (int)floor(
        (strtotime(date('Y-m-d', $ts)) - strtotime(date('Y-m-d'))) / 86400
    );
    $daysLeftText = $daysLeft === 0 ? '今日' : "あと{$daysLeft}日";
}

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ホーム | 就活サポートシステム</title>
    <link rel="stylesheet" href="css_home.css">
</head>
<body>

<?php
// 画面上部のヘッダー（ログイン状態に応じたメニューは header.php 側で制御）
require __DIR__ . '/header.php';
?>

<main class="home">

    <section class="welcome">
        <h1>ホーム</h1>
        <?php if ($displayName !== ''): ?>
            <p class="welcome-text">ようこそ、<strong><?= h($displayName) ?></strong> さん</p>
        <?php endif; ?>
    </section>

    <?php if ($role === 'student'): ?>

        <!-- 直近の予定 -->
        <section class="card next-event">
            <h2 class="card-title">直近の予定</h2>

            <?php if ($nextEvent): ?>
                <div class="event-body">
                    <p class="event-company"><?= h($nextEvent['company_name']) ?></p>
                    <p class="event-date"><?= h($eventDateText) ?></p>
                    <p class="event-meta">
                        <?php if (!empty($nextEvent['next_event_type'])): ?>
                            <span class="badge badge-<?= h(strtolower($nextEvent['next_event_type'])) ?>">
                                <?= h($eventTypeLabels[$nextEvent['next_event_type']] ?? $nextEvent['next_event_type']) ?>
                            </span>
                        <?php endif; ?>
                        <span class="days-left"><?= h($daysLeftText) ?></span>
                    </p>
                </div>
            <?php else: ?>
                <p class="empty">予定されている選考はありません。</p>
            <?php endif; ?>
        </section>

        <!-- 画面遷移ボタン -->
        <section class="menu">
            <a class="menu-btn" href="companies.php">
                <span class="menu-btn-title">志望企業一覧</span>
                <span class="menu-btn-desc">登録した企業と選考状況を確認・更新</span>
            </a>
            <a class="menu-btn" href="activ_memos.php">
                <span class="menu-btn-title">選考メモ一覧</span>
                <span class="menu-btn-desc">面接の振り返りメモを確認・記録</span>
            </a>
        </section>

    <?php else: ?>

        <!-- 教員向け -->
        <section class="menu">
            <a class="menu-btn" href="progress.php">
                <span class="menu-btn-title">進捗一覧</span>
                <span class="menu-btn-desc">学生全体の就職活動状況を確認</span>
            </a>
        </section>

    <?php endif; ?>

</main>

</body>
</html>
