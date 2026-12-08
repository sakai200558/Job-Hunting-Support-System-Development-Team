<?php
// 教員機能(メンバーE)共通: ログイン確認・DB接続・表示用ヘルパー
if (session_status() === PHP_SESSION_NONE) session_start();

// ★先行開発用: ログイン機能が出来るまで教員(users.id=1)として動かす。結合時は false に。
const DEV_MODE = true;
if (DEV_MODE && empty($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['role'] = 'teacher';
}

// ★db.php は共通のDB接続ファイルを想定($pdo を用意するもの)。名前が違う場合はここだけ直す
require_once __DIR__ . '/../db.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec('PRAGMA foreign_keys = ON');

// 権限は role で判定(教員のみ)
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'teacher') {
    header('Location: ../login.php');
    exit;
}

const STATUS_LABELS = [
    '検討中' => '検討中', '応募済' => '応募済', '書類選考' => '書類選考中',
    '一次面接' => '一次面接中', '二次面接' => '二次面接中', '最終面接' => '最終面接中',
    '内定' => '内定', '不採用' => '不採用', '辞退' => '辞退',
];
const STATUS_CLASSES = [
    '検討中' => 'st-idle', '応募済' => 'st-active', '書類選考' => 'st-active',
    '一次面接' => 'st-active', '二次面接' => 'st-active', '最終面接' => 'st-active',
    '内定' => 'st-offer', '不採用' => 'st-closed', '辞退' => 'st-closed',
];
const EVENT_LABELS = ['INTERVIEW' => '面接', 'DOCUMENT' => '書類締切', 'OTHER' => 'その他'];

function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function status_badge(?string $status): string {
    if ($status === null || $status === '') return '<span class="badge st-idle">未登録</span>';
    return '<span class="badge ' . (STATUS_CLASSES[$status] ?? 'st-idle') . '">'
         . h(STATUS_LABELS[$status] ?? $status) . '</span>';
}

function render_head(string $title, string $active = ''): void { ?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($title) ?> | 就活サポート</title>
  <link rel="stylesheet" href="../css/teacher.css">
</head>
<body>
<header class="site-header">
  <div class="wrap">
    <span class="brand">就活サポート 教員用</span>
    <nav>
      <a href="progress.php"<?= $active === 'progress' ? ' class="current"' : '' ?>>進捗一覧</a>
    </nav>
  </div>
</header>
<main class="wrap">
<?php }

function render_foot(): void { ?>
</main>
</body>
</html>
<?php }