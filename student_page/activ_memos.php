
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
  
</head>
<body>
    <?php
      $headerActivePage = 'memos';
      $headerUserName = 'ユーザー名';

      include __DIR__ . '/../header.php';
      ?>

  <main class="page-container">
    <header class="page-header">
      <div>
        <h1 class="page-title">選考メモ一覧</h1>
        <p class="page-description">企業ごとの選考状況やメモを確認できます。</p>
      </div>
      <button type="button" class="primary-button" id="openRegisterButton">＋ 新規登録</button>
    </header>

    <section class="panel">
      <div class="filter-area">
        <div class="form-item">
          <label for="companyFilter">企業名</label>
          <input type="text" id="companyFilter" placeholder="企業名で検索">
        </div>

        <div class="form-item">
          <label for="statusFilter">選考状況</label>
          <select id="statusFilter">
            <option value="">すべて</option>
            <option value="応募前">応募前</option>
            <option value="書類選考">書類選考</option>
            <option value="一次面接">一次面接</option>
            <option value="二次面接">二次面接</option>
            <option value="最終面接">最終面接</option>
            <option value="内定">内定</option>
            <option value="不採用">不採用</option>
          </select>
        </div>

        <div class="form-item keyword-field">
          <label for="keywordFilter">メモのキーワード</label>
          <input type="text" id="keywordFilter" placeholder="メモの内容から検索">
        </div>

        <button type="button" class="secondary-button filter-button" id="clearFilterButton">条件をクリア</button>
      </div>

      <p class="result-count" id="resultCount">0件</p>

      <div class="table-wrap">
        <table class="memo-table">
          <thead>
            <tr>
              <th>企業名</th>
              <th>選考状況</th>
              <th>次回選考日</th>
              <th>メモ</th>
              <th>操作</th>
            </tr>
          </thead>
          <tbody id="memoTableBody"></tbody>
        </table>
      </div>
    </section>
  </main>

  <!-- 新規登録モーダル -->
  <div class="modal" id="registerModal" aria-hidden="true">
    <section class="modal-content" role="dialog" aria-modal="true" aria-labelledby="registerModalTitle">
      <div class="modal-header">
        <h2 class="modal-title" id="registerModalTitle">選考メモの新規登録</h2>
        <button type="button" class="close-button" data-close="registerModal" aria-label="閉じる">×</button>
      </div>

      <form class="modal-form" id="registerForm">
        <div class="form-item">
          <label for="registerCompany">企業名 <span aria-hidden="true">*</span></label>
          <input type="text" id="registerCompany" required maxlength="100" placeholder="例：株式会社〇〇">
        </div>

        <div class="form-item">
          <label for="registerStatus">選考状況 <span aria-hidden="true">*</span></label>
          <select id="registerStatus" required>
            <option value="">選択してください</option>
            <option value="応募前">応募前</option>
            <option value="書類選考">書類選考</option>
            <option value="一次面接">一次面接</option>
            <option value="二次面接">二次面接</option>
            <option value="最終面接">最終面接</option>
            <option value="内定">内定</option>
            <option value="不採用">不採用</option>
          </select>
        </div>

        <div class="form-item">
          <label for="registerDate">次回選考日</label>
          <input type="date" id="registerDate">
        </div>

        <div class="form-item">
          <label for="registerMemo">メモ</label>
          <textarea id="registerMemo" placeholder="説明会や面接で聞いたこと、気になったことなど"></textarea>
        </div>

        <div class="modal-actions">
          <button type="button" class="secondary-button" data-close="registerModal">キャンセル</button>
          <button type="submit" class="primary-button">登録する</button>
        </div>
      </form>
    </section>
  </div>

  <!-- 編集モーダル -->
  <div class="modal" id="editModal" aria-hidden="true">
    <section class="modal-content" role="dialog" aria-modal="true" aria-labelledby="editModalTitle">
      <div class="modal-header">
        <h2 class="modal-title" id="editModalTitle">選考メモの編集</h2>
        <button type="button" class="close-button" data-close="editModal" aria-label="閉じる">×</button>
      </div>

      <form class="modal-form" id="editForm">
        <input type="hidden" id="editId">

        <div class="form-item">
          <label for="editCompany">企業名 <span aria-hidden="true">*</span></label>
          <input type="text" id="editCompany" required maxlength="100">
        </div>

        <div class="form-item">
          <label for="editStatus">選考状況 <span aria-hidden="true">*</span></label>
          <select id="editStatus" required>
            <option value="応募前">応募前</option>
            <option value="書類選考">書類選考</option>
            <option value="一次面接">一次面接</option>
            <option value="二次面接">二次面接</option>
            <option value="最終面接">最終面接</option>
            <option value="内定">内定</option>
            <option value="不採用">不採用</option>
          </select>
        </div>

        <div class="form-item">
          <label for="editDate">次回選考日</label>
          <input type="date" id="editDate">
        </div>

        <div class="form-item">
          <label for="editMemo">メモ</label>
          <textarea id="editMemo"></textarea>
        </div>

        <div class="edit-actions">
          <button type="button" class="danger-button" id="deleteButton">このメモを削除</button>
          <div class="edit-actions-right">
            <button type="button" class="secondary-button" data-close="editModal">キャンセル</button>
            <button type="submit" class="primary-button">保存する</button>
          </div>
        </div>
      </form>
    </section>
  </div>

  <style>
    /* =============================
       基本設定
    ============================= */
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 32px 20px;
      background: #f3f6fb;
      color: #263445;
      font-family: "Yu Gothic", "Meiryo", sans-serif;
    }

    button, input, select, textarea {
      font: inherit;
    }

    .page-container {
      width: min(1100px, 100%);
      margin: 0 auto;
    }

    .page-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 24px;
    }

    .page-title {
      margin: 0;
      color: #233b5d;
      font-size: 28px;
    }

    .page-description {
      margin: 8px 0 0;
      color: #718096;
      font-size: 14px;
    }

    .primary-button,
    .secondary-button,
    .danger-button {
      border: 0;
      border-radius: 8px;
      padding: 11px 18px;
      cursor: pointer;
      transition: background .2s, transform .2s;
    }

    .primary-button {
      background: #3976bd;
      color: #fff;
      font-weight: 700;
    }

    .primary-button:hover {
      background: #2d639f;
    }

    .secondary-button {
      background: #e8edf4;
      color: #334155;
    }

    .secondary-button:hover {
      background: #dce4ee;
    }

    .danger-button {
      background: #fff0f0;
      color: #c0392b;
    }

    .danger-button:hover {
      background: #ffe0e0;
    }

    button:active {
      transform: translateY(1px);
    }

    .panel {
      padding: 24px;
      border: 1px solid #e1e8f0;
      border-radius: 14px;
      background: #fff;
      box-shadow: 0 4px 18px rgba(37, 58, 85, .05);
    }

    /* =============================
       絞り込みエリア
    ============================= */
    .filter-area {
      display: grid;
      grid-template-columns: 1fr 1fr 1.4fr auto;
      gap: 14px;
      align-items: end;
      margin-bottom: 22px;
    }

    .form-item label {
      display: block;
      margin-bottom: 7px;
      color: #526174;
      font-size: 13px;
      font-weight: 700;
    }

    .form-item input,
    .form-item select,
    .form-item textarea {
      width: 100%;
      min-height: 42px;
      padding: 10px 12px;
      border: 1px solid #cfd8e3;
      border-radius: 7px;
      background: #fff;
      color: #263445;
      outline: none;
    }

    .form-item input:focus,
    .form-item select:focus,
    .form-item textarea:focus {
      border-color: #5791cc;
      box-shadow: 0 0 0 3px rgba(57, 118, 189, .12);
    }

    .filter-button {
      min-height: 42px;
      white-space: nowrap;
    }

    .result-count {
      margin: 0 0 12px;
      color: #718096;
      font-size: 13px;
    }

    /* =============================
       一覧テーブル
    ============================= */
    .table-wrap {
      overflow-x: auto;
    }

    .memo-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 650px;
    }

    .memo-table th,
    .memo-table td {
      padding: 15px 14px;
      border-bottom: 1px solid #e8edf3;
      text-align: left;
      vertical-align: middle;
    }

    .memo-table th {
      background: #f5f8fc;
      color: #526174;
      font-size: 13px;
      font-weight: 700;
    }

    .memo-table td {
      font-size: 14px;
    }

    .memo-table tbody tr:hover {
      background: #f9fbfe;
    }

    .company-name {
      color: #2e639d;
      font-weight: 700;
    }

    .status-label {
      display: inline-block;
      padding: 5px 10px;
      border-radius: 20px;
      background: #eaf2fb;
      color: #356b9f;
      font-size: 12px;
      white-space: nowrap;
    }

    .memo-preview {
      max-width: 360px;
      overflow: hidden;
      color: #5d6878;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .edit-button {
      padding: 7px 12px;
      border: 1px solid #cbd8e6;
      border-radius: 6px;
      background: #fff;
      color: #356b9f;
      cursor: pointer;
    }

    .edit-button:hover {
      background: #edf4fb;
    }

    .empty-message {
      padding: 36px 12px !important;
      color: #8793a3;
      text-align: center !important;
    }

    /* =============================
       モーダル
    ============================= */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      inset: 0;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background: rgba(23, 37, 55, .48);
    }

    .modal.is-open {
      display: flex;
    }

    .modal-content {
      width: min(560px, 100%);
      max-height: 90vh;
      overflow-y: auto;
      padding: 26px;
      border-radius: 14px;
      background: #fff;
      box-shadow: 0 16px 50px rgba(0, 0, 0, .2);
    }

    .modal-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 22px;
    }

    .modal-title {
      margin: 0;
      color: #233b5d;
      font-size: 21px;
    }

    .close-button {
      width: 34px;
      height: 34px;
      border: 0;
      border-radius: 50%;
      background: #f0f3f7;
      color: #526174;
      font-size: 21px;
      cursor: pointer;
    }

    .modal-form {
      display: grid;
      gap: 16px;
    }

    .form-item textarea {
      min-height: 140px;
      resize: vertical;
      line-height: 1.6;
    }

    .modal-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 8px;
    }

    .edit-actions {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-top: 22px;
    }

    .edit-actions-right {
      display: flex;
      gap: 10px;
    }

    @media (max-width: 760px) {
      body {
        padding: 22px 12px;
      }

      .page-header {
        align-items: flex-start;
        flex-direction: column;
      }

      .page-title {
        font-size: 24px;
      }

      .filter-area {
        grid-template-columns: 1fr 1fr;
      }

      .filter-area .keyword-field {
        grid-column: 1 / -1;
      }

      .filter-button {
        width: 100%;
      }

      .panel {
        padding: 16px;
      }
    }

    @media (max-width: 440px) {
      .filter-area {
        grid-template-columns: 1fr;
      }

      .filter-area .keyword-field {
        grid-column: auto;
      }

      .edit-actions {
        align-items: stretch;
        flex-direction: column;
      }

      .edit-actions-right {
        justify-content: flex-end;
      }
    }
  </style>

  <script>
    // =============================
    // サンプルデータ
    // 実際のDBと接続するときは、この配列の代わりにPHPからデータを取得します。
    // =============================
    let memoList = [
      {
        id: 1,
        company: "株式会社サンプル",
        status: "一次面接",
        date: "2026-12-10",
        memo: "一次面接では、制作したWebアプリについて説明する。チーム開発で担当した機能を整理しておく。"
      },
      {
        id: 2,
        company: "テストシステム株式会社",
        status: "書類選考",
        date: "",
        memo: "説明会で研修制度について質問した。配属先やリモートワークの条件も確認したい。"
      },
      {
        id: 3,
        company: "名古屋ソフトウェア株式会社",
        status: "応募前",
        date: "",
        memo: "募集要項を確認する。初任給と勤務地、客先常駐の有無を調べる。"
      }
    ];

    const tableBody = document.getElementById("memoTableBody");
    const resultCount = document.getElementById("resultCount");

    // 日付を画面表示用に整える
    function formatDate(date) {
      if (!date) return "未設定";
      const parts = date.split("-");
      return `${Number(parts[0])}年${Number(parts[1])}月${Number(parts[2])}日`;
    }

    // 一覧を表示する
    function renderMemos() {
      const companyWord = document.getElementById("companyFilter").value.trim().toLowerCase();
      const statusWord = document.getElementById("statusFilter").value;
      const keywordWord = document.getElementById("keywordFilter").value.trim().toLowerCase();

      const filteredList = memoList.filter(memo => {
        const matchesCompany = memo.company.toLowerCase().includes(companyWord);
        const matchesStatus = statusWord === "" || memo.status === statusWord;
        const matchesKeyword = memo.memo.toLowerCase().includes(keywordWord);
        return matchesCompany && matchesStatus && matchesKeyword;
      });

      tableBody.replaceChildren();
      resultCount.textContent = `${filteredList.length}件`;

      if (filteredList.length === 0) {
        const row = document.createElement("tr");
        const cell = document.createElement("td");
        cell.colSpan = 5;
        cell.className = "empty-message";
        cell.textContent = "該当する選考メモはありません。";
        row.appendChild(cell);
        tableBody.appendChild(row);
        return;
      }

      filteredList.forEach(memo => {
        const row = document.createElement("tr");

        const companyCell = document.createElement("td");
        companyCell.className = "company-name";
        companyCell.textContent = memo.company;

        const statusCell = document.createElement("td");
        const statusLabel = document.createElement("span");
        statusLabel.className = "status-label";
        statusLabel.textContent = memo.status;
        statusCell.appendChild(statusLabel);

        const dateCell = document.createElement("td");
        dateCell.textContent = formatDate(memo.date);

        const memoCell = document.createElement("td");
        memoCell.className = "memo-preview";
        memoCell.textContent = memo.memo || "（メモなし）";
        memoCell.title = memo.memo;

        const actionCell = document.createElement("td");
        const editButton = document.createElement("button");
        editButton.type = "button";
        editButton.className = "edit-button";
        editButton.textContent = "編集";
        editButton.addEventListener("click", () => openEditModal(memo.id));
        actionCell.appendChild(editButton);

        row.append(companyCell, statusCell, dateCell, memoCell, actionCell);
        tableBody.appendChild(row);
      });
    }

    // モーダルを開く
    function openModal(modalId) {
      const modal = document.getElementById(modalId);
      modal.classList.add("is-open");
      modal.setAttribute("aria-hidden", "false");
    }

    // モーダルを閉じる
    function closeModal(modalId) {
      const modal = document.getElementById(modalId);
      modal.classList.remove("is-open");
      modal.setAttribute("aria-hidden", "true");
    }

    // 新規登録モーダルを開く
    document.getElementById("openRegisterButton").addEventListener("click", () => {
      document.getElementById("registerForm").reset();
      openModal("registerModal");
    });

    // 新規登録
    document.getElementById("registerForm").addEventListener("submit", event => {
      event.preventDefault();

      const newMemo = {
        id: Date.now(),
        company: document.getElementById("registerCompany").value.trim(),
        status: document.getElementById("registerStatus").value,
        date: document.getElementById("registerDate").value,
        memo: document.getElementById("registerMemo").value.trim()
      };

      if (!newMemo.company || !newMemo.status) {
        alert("企業名と選考状況を入力してください。");
        return;
      }

      memoList.unshift(newMemo);
      closeModal("registerModal");
      renderMemos();
    });

    // 編集モーダルを開く
    function openEditModal(id) {
      const memo = memoList.find(item => item.id === id);
      if (!memo) return;

      document.getElementById("editId").value = memo.id;
      document.getElementById("editCompany").value = memo.company;
      document.getElementById("editStatus").value = memo.status;
      document.getElementById("editDate").value = memo.date;
      document.getElementById("editMemo").value = memo.memo;
      openModal("editModal");
    }

    // 編集内容を保存
    document.getElementById("editForm").addEventListener("submit", event => {
      event.preventDefault();

      const id = Number(document.getElementById("editId").value);
      const memo = memoList.find(item => item.id === id);
      if (!memo) return;

      memo.company = document.getElementById("editCompany").value.trim();
      memo.status = document.getElementById("editStatus").value;
      memo.date = document.getElementById("editDate").value;
      memo.memo = document.getElementById("editMemo").value.trim();

      closeModal("editModal");
      renderMemos();
    });

    // メモを削除
    document.getElementById("deleteButton").addEventListener("click", () => {
      const id = Number(document.getElementById("editId").value);
      const memo = memoList.find(item => item.id === id);
      if (!memo) return;

      if (!confirm(`「${memo.company}」の選考メモを削除しますか？`)) return;

      memoList = memoList.filter(item => item.id !== id);
      closeModal("editModal");
      renderMemos();
    });

    // 絞り込み
    document.getElementById("companyFilter").addEventListener("input", renderMemos);
    document.getElementById("statusFilter").addEventListener("change", renderMemos);
    document.getElementById("keywordFilter").addEventListener("input", renderMemos);

    // 絞り込み条件をクリア
    document.getElementById("clearFilterButton").addEventListener("click", () => {
      document.getElementById("companyFilter").value = "";
      document.getElementById("statusFilter").value = "";
      document.getElementById("keywordFilter").value = "";
      renderMemos();
    });

    // 閉じるボタンとモーダル外側のクリック
    document.querySelectorAll("[data-close]").forEach(button => {
      button.addEventListener("click", () => closeModal(button.dataset.close));
    });

    document.querySelectorAll(".modal").forEach(modal => {
      modal.addEventListener("click", event => {
        if (event.target === modal) closeModal(modal.id);
      });
    });

    // 初回表示
    renderMemos();
  </script>
</body>
</html>
