<?php
session_start();

// 1. 仮ログイン設定（※メンバーBのログイン機能完成後は削除）
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['role'] = 'student';
}

// 2. SQLiteデータベース接続（schema.sql から自動構築）
$db_path = __DIR__ . '/../databases/job_hunting.db'; // 後藤さんのDBファイル名に合わせる
$schema_path = __DIR__ . '/../databases/schema.sql';

$pdo = new PDO('sqlite:' . $db_path);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec('PRAGMA foreign_keys = ON;');

// テーブルがまだ作られていなければ、schema.sql を自動実行して構築する
$table_exists = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='students'")->fetch();
if (!$table_exists && file_exists($schema_path)) {
    $pdo->exec(file_get_contents($schema_path));
    // テスト用の仮学生データ（user_id=1）も自動投入
    $pdo->exec("INSERT OR IGNORE INTO users (id, username, password_hash, role) VALUES (1, 'test', 'hash', 'student')");
    $pdo->exec("INSERT OR IGNORE INTO students (id, user_id, student_number, name) VALUES (1, 1, 'S001', 'テスト学生')");
}


// 3. ログイン中の user_id から students の id と name を取得
$stmt = $pdo->prepare('SELECT id, name FROM students WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$student_row = $stmt->fetch();
$student_id = (int)($student_row['id'] ?? 0);
$student_name = $student_row['name'] ?? 'ユーザー';


// 4. POST送信された時の処理（登録・更新・削除）
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        // 新規登録
        $event_type = !empty($_POST['next_event_type']) ? $_POST['next_event_type'] : null;
        $event_date = !empty($_POST['next_event_date']) ? str_replace('T', ' ', $_POST['next_event_date']) : null;

        $sql = 'INSERT INTO applications (student_id, company_name, desired_job, status, next_event_type, next_event_date)
                VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $student_id,
            trim($_POST['company_name']),
            trim($_POST['desired_job'] ?? ''),
            $_POST['status'],
            $event_type,
            $event_date
        ]);

    } elseif ($action === 'update') {
        // 編集・更新
        $event_type = !empty($_POST['next_event_type']) ? $_POST['next_event_type'] : null;
        $event_date = !empty($_POST['next_event_date']) ? str_replace('T', ' ', $_POST['next_event_date']) : null;

        $sql = 'UPDATE applications
                SET company_name = ?, desired_job = ?, status = ?, next_event_type = ?, next_event_date = ?, updated_at = CURRENT_TIMESTAMP
                WHERE id = ? AND student_id = ?';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            trim($_POST['company_name']),
            trim($_POST['desired_job'] ?? ''),
            $_POST['status'],
            $event_type,
            $event_date,
            (int)$_POST['id'],
            $student_id
        ]);

    } elseif ($action === 'quick_status') {
        // 一覧からのステータス直接変更
        $sql = 'UPDATE applications SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ? AND student_id = ?';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_POST['status'], (int)$_POST['id'], $student_id]);

    } elseif ($action === 'delete') {
        // 削除（外部キー制約のため関連メモを先に消す）
        $id = (int)$_POST['id'];
        $pdo->prepare('DELETE FROM selection_memos WHERE application_id = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM applications WHERE id = ? AND student_id = ?')->execute([$id, $student_id]);
    }

    // 二重送信防止のため自分自身にリダイレクト
    header('Location: companies.php');
    exit;
}

// 5. 一覧表示用のデータ取得
$stmt = $pdo->prepare('SELECT * FROM applications WHERE student_id = ? ORDER BY next_event_date ASC, updated_at DESC');
$stmt->execute([$student_id]);
$companies = $stmt->fetchAll();

// 画面表示用のラベル定義
$status_list = ['検討中', '応募済', '書類選考', '一次面接', '二次面接', '最終面接', '内定', '不採用', '辞退'];
$event_labels = ['INTERVIEW' => '面接', 'DOCUMENT' => '書類締切', 'OTHER' => 'その他'];

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>志望企業管理</title>
    <style>
        body { font-family: sans-serif; margin: 20px; background: #f8f9fa; }
        .container { max-width: 1000px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #f1f3f5; }
        .btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 0.9rem; }
        .btn-add { background: #007bff; color: #fff; }
        .btn-memo { background: #17a2b8; color: #fff; }
        .btn-edit { background: #28a745; color: #fff; }
        .btn-del { background: #dc3545; color: #fff; }
        /* モーダル用CSS（パーツ④で使用） */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; }
        .modal-box { background: #fff; padding: 20px; border-radius: 8px; width: 90%; max-width: 450px; }
        .form-row { margin-bottom: 12px; }
        .form-row label { display: block; font-weight: bold; margin-bottom: 4px; }
        .form-row input, .form-row select { width: 100%; padding: 8px; box-sizing: border-box; }
    </style>
</head>
<body>
 <?php
//共通ヘッダーの読み込み
//$headerActivePage = 'companies'; // 企業管理ページであることを指定
$headerUserName   = $student_name; // ログイン中の学生名を表示
include '../header.php';
?> 

<div class="container">
    <div class="top-bar">
        <h1>志望企業一覧</h1>
        <button type="button" class="btn btn-add" onclick="openCreateModal()">＋ 新規企業を登録</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>企業名</th>
                <th>志望職種</th>
                <th>選考ステータス</th>
                <th>次回予定</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($companies as $c): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($c['company_name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td><?= htmlspecialchars($c['desired_job'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <!-- 一覧から直接ステータス変更 -->
                        <form method="POST" style="margin:0;">
                            <input type="hidden" name="action" value="quick_status">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <select name="status" onchange="this.form.submit()">
                                <?php foreach ($status_list as $st): ?>
                                    <option value="<?= $st ?>" <?= $c['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td>
                        <?php if (!empty($c['next_event_date'])): ?>
                            [<?= $event_labels[$c['next_event_type']] ?? '予定' ?>]
                            <?= htmlspecialchars(date('Y/m/d H:i', strtotime($c['next_event_date'])), ENT_QUOTES, 'UTF-8') ?>
                        <?php else: ?>
                            未設定
                        <?php endif; ?>
                    </td>
                          <td>
                        <!-- 【北野さん連携】選考メモ画面へ企業ID（application_id）を渡して遷移 -->
                        <a href="activ_memos.php?application_id=<?= $c['id'] ?>" class="btn btn-memo">メモ</a>
                        
                        <!-- 編集モーダルを開く -->
                        <button type="button" class="btn btn-edit" onclick='openEditModal(<?= json_encode($c, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>編集</button>
                        
                        <!-- 削除処理（POST送信） -->
                        <form method="POST" style="display:inline;" onsubmit="return confirm('削除しますか？');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <button type="submit" class="btn btn-del">削除</button>
                        </form>
                    </td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- 新規登録・編集 共通モーダル -->
<div id="companyModal" class="modal">
    <div class="modal-box">
        <h2 id="modalTitle">志望企業の新規登録</h2>
        <form method="POST">
            <input type="hidden" name="action" id="formAction" value="create">
            <input type="hidden" name="id" id="companyId" value="">

            <div class="form-row">
                <label>企業名（必須）</label>
                <input type="text" name="company_name" id="company_name" required>
            </div>

            <div class="form-row">
                <label>志望職種</label>
                <input type="text" name="desired_job" id="desired_job">
            </div>

            <div class="form-row">
                <label>選考ステータス</label>
                <select name="status" id="status">
                    <?php foreach ($status_list as $st): ?>
                        <option value="<?= $st ?>"><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <label>次回予定の種類</label>
                <select name="next_event_type" id="next_event_type">
                    <option value="">-- 設定なし --</option>
                    <option value="INTERVIEW">面接</option>
                    <option value="DOCUMENT">書類締切</option>
                    <option value="OTHER">その他</option>
                </select>
            </div>

            <div class="form-row">
                <label>次回予定の日時</label>
                <input type="datetime-local" name="next_event_date" id="next_event_date">
            </div>

            <div style="text-align: right; margin-top: 16px;">
                <button type="button" class="btn" onclick="closeModal()">キャンセル</button>
                <button type="submit" class="btn btn-add">保存する</button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('companyModal');

    // 新規登録モードでモーダルを開く
    function openCreateModal() {
        document.getElementById('modalTitle').textContent = '志望企業の新規登録';
        document.getElementById('formAction').value = 'create';
        document.getElementById('companyId').value = '';
        document.getElementById('company_name').value = '';
        document.getElementById('desired_job').value = '';
        document.getElementById('status').value = '検討中';
        document.getElementById('next_event_type').value = '';
        document.getElementById('next_event_date').value = '';
        modal.style.display = 'flex';
    }

    // 編集モードでモーダルを開く（既存データをセット）
    function openEditModal(company) {
        document.getElementById('modalTitle').textContent = '志望企業の編集';
        document.getElementById('formAction').value = 'update';
        document.getElementById('companyId').value = company.id;
        document.getElementById('company_name').value = company.company_name;
        document.getElementById('desired_job').value = company.desired_job || '';
        document.getElementById('status').value = company.status;
        document.getElementById('next_event_type').value = company.next_event_type || '';
        document.getElementById('next_event_date').value = company.next_event_date ? company.next_event_date.replace(' ', 'T').slice(0, 16) : '';
        modal.style.display = 'flex';
    }

    // モーダルを閉じる
    function closeModal() {
        modal.style.display = 'none';
    }

    // 黒い背景クリックでモーダルを閉じる
    window.onclick = function(event) {
        if (event.target === modal) {
            closeModal();
        }
    };
</script>

</body>
</html>

