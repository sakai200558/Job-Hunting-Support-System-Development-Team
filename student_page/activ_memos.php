
<?php
// session_start();

// 未ログイン時にlogin.phpに移動
// if (!isset($_SESSION['user_id'])) {
//     header('Location: ../login.php');
//     exit;
// }

// DB接続
// require_once '../db_connect.php';

// 選考メモDB一覧取得
// ※ DB接続変数やテーブル構成に合わせて後から追加


?>

<!-- htmlここから -->

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>選考メモ一覧</title>
  <link rel="stylesheet" href="../css/activ_memos.css">
</head>
<body>
  <main class="page-container">
    <header class="page-header">
      <div>
        <p class="eyebrow">JOB HUNTING SUPPORT</p>
        <h1>選考メモ一覧</h1>
        <p class="page-description">
          企業ごとの選考状況や振り返りを確認できます。
        </p>
      </div>

      <button type="button" class="button button-primary" id="open-register">
        ＋ メモを登録
      </button>
    </header>

    <!-- 絞り込み -->
    <section class="filter-card" aria-label="選考メモの絞り込み">
      <div class="filter-grid">
        <label class="field">
          <span>企業名</span>
          <input type="search" id="company-filter" placeholder="企業名を入力">
        </label>

        <label class="field">
          <span>選考ステータス</span>
          <select id="status-filter">
            <option value="">すべて</option>
            <option>応募前</option>
            <option>書類選考</option>
            <option>一次面接</option>
            <option>二次面接</option>
            <option>最終面接</option>
            <option>内定</option>
            <option>不採用</option>
          </select>
        </label>

        <label class="field field-keyword">
          <span>メモのキーワード</span>
          <input type="search" id="keyword-filter" placeholder="メモに含まれる言葉">
        </label>
      </div>

      <div class="filter-actions">
        <button type="button" class="button button-primary" id="search-button">
          検索
        </button>

        <button type="button" class="button button-secondary" id="reset-button">
          リセット
        </button>
      </div>
    </section>

    <!-- 一覧 -->
    <section class="list-section">
      <div class="list-heading">
        <h2>登録したメモ</h2>
        <p id="result-count" aria-live="polite">0件</p>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th class="company-col">企業名</th>
              <th class="status-col">選考状況</th>
              <th>振り返りメモ</th>
              <th class="action-col">操作</th>
            </tr>
          </thead>

          <tbody id="memo-list"></tbody>
        </table>

        <div class="empty-state" id="empty-state" hidden>
          <div class="empty-icon">📝</div>
          <h3>選考メモがありません</h3>
          <p>検索条件を変更するか、新しいメモを登録してください。</p>
        </div>
      </div>
    </section>
  </main>

  <!-- 登録モーダル -->
  <div class="modal-backdrop" id="register-modal" hidden>
    <section class="modal" role="dialog" aria-modal="true"
             aria-labelledby="register-title">

      <div class="modal-header">
        <div>
          <p class="modal-eyebrow">NEW MEMO</p>
          <h2 id="register-title">選考メモを登録</h2>
        </div>

        <button type="button" class="icon-button close-modal" aria-label="閉じる">
          ×
        </button>
      </div>

      <form id="register-form">
        <label class="field">
          <span>企業名 <b class="required">必須</b></span>
          <input name="company" required maxlength="150"
                 placeholder="例：株式会社〇〇">
        </label>

        <label class="field">
          <span>選考ステータス <b class="required">必須</b></span>
          <select name="status" required>
            <option value="">選択してください</option>
            <option>応募前</option>
            <option>書類選考</option>
            <option>一次面接</option>
            <option>二次面接</option>
            <option>最終面接</option>
            <option>内定</option>
            <option>不採用</option>
          </select>
        </label>

        <label class="field">
          <span>振り返りメモ <b class="required">必須</b></span>
          <textarea name="memo" rows="5" required maxlength="3000"
                    placeholder="選考で聞かれたこと、次回に向けた振り返りなど"></textarea>
        </label>

        <div class="modal-footer">
          <button type="button" class="button button-secondary close-modal">
            キャンセル
          </button>

          <button type="submit" class="button button-primary">
            登録する
          </button>
        </div>
      </form>
    </section>
  </div>

  <!-- 編集・削除モーダル -->
  <div class="modal-backdrop" id="edit-modal" hidden>
    <section class="modal" role="dialog" aria-modal="true"
             aria-labelledby="edit-title">

      <div class="modal-header">
        <div>
          <p class="modal-eyebrow">EDIT MEMO</p>
          <h2 id="edit-title">選考メモを編集</h2>
        </div>

        <button type="button" class="icon-button close-modal" aria-label="閉じる">
          ×
        </button>
      </div>

      <form id="edit-form">
        <input type="hidden" name="id">

        <label class="field">
          <span>企業名 <b class="required">必須</b></span>
          <input name="company" required maxlength="150">
        </label>

        <label class="field">
          <span>選考ステータス <b class="required">必須</b></span>
          <select name="status" required>
            <option>応募前</option>
            <option>適性検査</option>
            <option>書類選考</option>
            <option>一次面接</option>
            <option>二次面接</option>
            <option>最終面接</option>
            <option>内定</option>
            <option>内定辞退</option>
            <option>不採用</option>
          </select>
        </label>

        <label class="field">
          <span>振り返りメモ <b class="required">必須</b></span>
          <textarea name="memo" rows="5" required maxlength="3000"></textarea>
        </label>

        <div class="modal-footer modal-footer-split">
          <button type="button" class="button button-danger-outline"
                  id="delete-button">
            このメモを削除
          </button>

          <div class="footer-right">
            <button type="button" class="button button-secondary close-modal">
              キャンセル
            </button>

            <button type="submit" class="button button-primary">
              変更を保存
            </button>
          </div>
        </div>
      </form>
    </section>
  </div>

  <script src="../js/activ_memos.js"></script>
</body>
</html>
<!-- htmlここまで -->
