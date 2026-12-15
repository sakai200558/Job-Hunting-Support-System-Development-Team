
<?php
// =========================================================
// JHS 共通ヘッダー
// =========================================================

// プロジェクトのルートURL
$baseUrl = '/Job-Hunting-Support-System-Development-Team';

// 現在開いているPHPファイル名を取得
$currentPage = basename($_SERVER['SCRIPT_NAME']);

// ユーザー情報（仮表示）
$headerUserName = '山田 太郎';
$headerUserRole = '学生';

// 現在のページに応じてメニューを選択状態にする
function isActivePage($pages, $currentPage) {
    return in_array($currentPage, $pages, true) ? ' active' : '';
}
?>

<style>
/* ==========================
   JHS 共通ヘッダー
========================== */

.jhs-header {
    width: 100%;
    min-height: 90px;
    padding: 12px 24px;
    margin-bottom: 20px;
    box-sizing: border-box;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;

    background: linear-gradient(
        110deg,
        #e1ebff 0%,
        #edf3ff 50%,
        #dce8ff 100%
    );

    border-bottom: 2px solid #8db5ff;
    border-radius: 0;

    box-shadow: 0 3px 8px rgba(83, 125, 190, 0.12);

}

/* ==========================
   ロゴ
========================== */

.header-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;

    padding: 6px 14px;
    background: rgba(255, 255, 255, 0.85);
    border-radius: 30px;

    color: #356ac5;
    font-size: 1.8rem;
    font-weight: bold;
    letter-spacing: 2px;
}

.logo-icon {
    width: 32px;
    height: 32px;
    flex-shrink: 0;
}

/* ==========================
   ナビゲーション
========================== */

.header-nav {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    flex: 1;
}

.nav-item {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;

    padding: 14px 18px;
    border-radius: 14px;

    color: #465d91;
    text-decoration: none;
    font-size: 17px;
    font-weight: bold;

    white-space: nowrap;
    transition: 0.2s;
}

/* アイコン */

.nav-icon {
    font-size: 22px;
    line-height: 1;
}

/* ホバー */

.nav-item:hover {
    background: rgba(255, 255, 255, 0.65);
    color: #2563c7;
}

/* 選択中 */

.nav-item.active {
    background: #ffffff;
    color: #2462c5;

    box-shadow: 0 3px 8px rgba(68, 113, 190, 0.15);
}

/* ==========================
   ユーザー情報
========================== */

.header-user {
    display: flex;
    align-items: center;
    gap: 16px;

    padding-left: 22px;
    border-left: 1px solid #9eb9e9;
    flex-shrink: 0;
}

.user-info {
    display: flex;
    align-items: center;
    text-decoration: none;
    gap: 10px;
    padding: 10px;
    color: inherit;
    border-radius: 10px;
}

.user-info:hover {
    background-color: #7398df;
}

.user-icon {
    width: 42px;
    height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;
    background: #c7d9fa;
    color: #4775c5;
    font-size: 20px;
}

.user-text {
    display: flex;
    flex-direction: column;
    gap: 3px;
    white-space: nowrap;
}

.user-name {
    color: #304d85;
    font-size: 16px;
    font-weight: bold;
}

.user-role {
    color: #61759d;
    font-size: 14px;
}

/* ==========================
   ログアウト
========================== */

.logout-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    padding: 13px 18px;
    border-radius: 12px;

    background: #7398df;
    color: #ffffff;

    text-decoration: none;
    font-size: 16px;
    font-weight: bold;
    white-space: nowrap;

    transition: 0.2s;
}

.logout-button:hover {
    background: #527fcf;
}

.logout-icon {
    font-size: 22px;
    line-height: 1;
}

/* ==========================
   タブレット対応
========================== */

@media (max-width: 1100px) {

    .jhs-header {
        gap: 10px;
        padding: 12px;
    }

    .header-logo {
        padding: 6px 10px;
        font-size: 1.6rem;
    }

    .logo-icon {
        width: 28px;
        height: 28px;
    }

    .nav-item {
        padding: 12px 10px;
        font-size: 15px;
        gap: 5px;
    }

    .header-user {
        gap: 10px;
        padding-left: 12px;
    }

    .logout-button {
        padding: 11px 12px;
        font-size: 15px;
    }

    .user-name {
        font-size: 15px;
    }

    .user-role {
        font-size: 13px;
    }
}

/* ==========================
   スマートフォン対応
========================== */

@media (max-width: 768px) {

    .jhs-header {
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 12px;
    }

    .header-logo {
        font-size: 1.5rem;
    }

    .header-user {
        border-left: none;
        padding-left: 0;
    }

    .header-nav {
        order: 3;
        width: 100%;
        flex-basis: 100%;
        justify-content: flex-start;
        overflow-x: auto;
    }

    .nav-item {
        flex-shrink: 0;
    }
}
</style>


<!-- ==========================
     ヘッダー本体
========================== -->

<header class="jhs-header">

    <!-- ロゴ・システム名 -->
    <div class="header-logo">

        <svg class="logo-icon" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="1.7"
             stroke-linecap="round" stroke-linejoin="round">

            <path d="M2 9L12 3L22 9L12 15L2 9Z"/>
            <path d="M6 11.5V16C9.5 19 14.5 19 18 16V11.5"/>
            <path d="M22 9V16"/>
            <circle cx="22" cy="18" r="1"/>

        </svg>

        <span>JHS</span>

    </div>


    <!-- ナビゲーション -->
    <nav class="header-nav">

        <!-- ホーム -->
        <a href="<?= $baseUrl ?>/home.php"
           class="nav-item<?= isActivePage(['home.php'], $currentPage) ?>">

            <span class="nav-icon">⌂</span>
            <span>ホーム</span>

        </a>


        <!-- 志望企業 -->
        <a href="<?= $baseUrl ?>/student_page/companies.php"
           class="nav-item<?= isActivePage(['companies.php'], $currentPage) ?>">

            <span class="nav-icon">
                <svg xmlns="http://www.w3.org/2000/svg"
                    width="22" height="22"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <rect x="4" y="2" width="16" height="20" rx="2"/>
                    <path d="M9 22v-4h6v4"/>
                    <path d="M8 6h.01M16 6h.01M12 6h.01"/>
                    <path d="M12 10h.01M16 10h.01M8 10h.01"/>
                    <path d="M12 14h.01M16 14h.01M8 14h.01"/>

                </svg>
            </span>
            <span>志望企業</span>

        </a>


        <!-- 選考メモ -->
        <a href="<?= $baseUrl ?>/student_page/activ_memos.php"
           class="nav-item<?= isActivePage(['activ_memos.php'], $currentPage) ?>">

            <span class="nav-icon">✎</span>
            <span>選考メモ</span>

        </a>


        <!-- 進捗状況 -->
        <a href="<?= $baseUrl ?>/teacher_page/progress.php"
           class="nav-item<?= isActivePage(['progress.php', 'student_detail.php'], $currentPage) ?>">

            <span class="nav-icon">▥</span>
            <span>進捗状況</span>

        </a>


        <!-- 管理者メニュー -->
        <a href="<?= $baseUrl ?>/users.php"
           class="nav-item<?= isActivePage(['users.php'], $currentPage) ?>">

            <span class="nav-icon">⚙</span>
            <span>管理者メニュー</span>

        </a>

    </nav>


    <!-- ユーザー情報・ログアウト -->
    <div class="header-user">

        <a href="<?= $baseUrl ?>/users.php" class="user-info">
            <div class="user-icon">●</div>

            <div class="user-text">
                <span class="user-name">
                    <?= htmlspecialchars($headerUserName, ENT_QUOTES, 'UTF-8') ?> さん
                </span>
                <span class="user-role">
                    <?= htmlspecialchars($headerUserRole, ENT_QUOTES, 'UTF-8') ?>
                </span>
            </div>
        </a>


        <!-- ログアウト -->
        <a href="<?= $baseUrl ?>/login.php" class="logout-button">

            <span class="logout-icon">➡</span>
            <span>ログアウト</span>

        </a>

    </div>

</header>
