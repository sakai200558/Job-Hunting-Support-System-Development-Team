<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function auth_db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $pdo = new PDO('sqlite:' . __DIR__ . '/databases/job_support.db', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}
function auth_h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function auth_user(): ?array { return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null; }
function auth_login(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => (int)$user['id'], 'username' => (string)$user['username'], 'role' => (string)$user['role']];
}
function auth_logout(): void { $_SESSION = []; session_regenerate_id(true); }
function auth_redirect(string $path): void { header('Location: ' . $path); exit; }
function auth_require_login(): array {
    $user = auth_user();
    if (!$user) auth_redirect('login.php');
    return $user;
}
function auth_require_teacher(): array {
    $user = auth_require_login();
    if (($user['role'] ?? '') !== 'teacher') { http_response_code(403); exit('この画面を利用する権限がありません。'); }
    return $user;
}
function auth_csrf(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function auth_check_csrf(): void {
    $sent = $_POST['csrf_token'] ?? '';
    $saved = $_SESSION['csrf_token'] ?? '';
    if (!is_string($sent) || !is_string($saved) || !hash_equals($saved, $sent)) { http_response_code(400); exit('不正なリクエストです。画面を開き直してください。'); }
}
function auth_password_error(string $password): ?string {
    if (!preg_match('/\A(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])[A-Za-z0-9]{10,20}\z/', $password)) return 'パスワードは英大文字・英小文字・数字を含む10〜20文字にしてください。';
    return null;
}
function auth_page_start(string $title): void {
    $user = auth_user();
    ?><!doctype html><html lang="ja"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= auth_h($title) ?> | 就活サポート</title><link rel="stylesheet" href="css/auth.css"></head><body>
    <div class="site"><header class="topbar"><a class="brand" href="home.php">就活サポート</a><nav class="nav">
    <?php if ($user): ?><a href="home.php">ホーム</a><a href="users.php">ユーザー情報</a><?php if ($user['role'] === 'teacher'): ?><a href="admin.php">管理</a><?php endif; ?><form class="nav-form" method="post" action="login.php"><input type="hidden" name="csrf_token" value="<?= auth_h(auth_csrf()) ?>"><input type="hidden" name="action" value="logout"><button class="nav-button">ログアウト</button></form>
    <?php else: ?><a href="login.php">ログイン</a><a href="signup.php">新規登録</a><?php endif; ?></nav></header><main class="main"><h1><?= auth_h($title) ?></h1>
    <?php
}
function auth_page_end(): void { ?></main><footer class="footer">就活サポートシステム</footer></div></body></html><?php }
