<?php
// =========================================================
// JHS 共通ヘッダー
// student_page 内の PHP ファイルから include して使用します。
// =========================================================

$headerActivePage = $headerActivePage ?? 'memos'; // home / memos / analysis / settings
$headerUserName = $headerUserName ?? 'ユーザー';
$headerLogoutUrl = $headerLogoutUrl ?? '../logout.php';

// student_page 内のページから読み込む場合の初期リンク先
$headerHomeUrl = $headerHomeUrl ?? '../home.php';
$headerMemosUrl = $headerMemosUrl ?? 'activ_memos.php';
$headerAnalysisUrl = $headerAnalysisUrl ?? 'self_analysis.php';
$headerSettingsUrl = $headerSettingsUrl ?? 'settings.php';

// HTMLへ出力する値をエスケープ
$headerEscape = static function ($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};
?>

<style>
/* ================================
   JHS 共通ヘッダー
   ================================ */
.jhs-header,
.jhs-header * {
    box-sizing: border-box;
}

.jhs-header {
    width: min(100%, 1600px);
    margin: 0 auto 32px;
    position: relative;
    z-index: 100;
    color: #243b5d;
    font-family: "Noto Sans JP", "Yu Gothic", "Meiryo", sans-serif;
}

.jhs-header__inner {
    min-height: 112px;
    display: grid;
    grid-template-columns: minmax(280px, 1fr) auto auto;
    align-items: center;
    gap: 24px;
    padding: 18px 26px;
    background: #fff;
    border: 1px solid #dce6f3;
    border-radius: 18px;
    box-shadow: 0 5px 18px rgba(39, 79, 130, .07);
}

/* ロゴ */
.jhs-brand {
    min-width: 0;
    display: flex;
    align-items: center;
    gap: 26px;
    color: inherit;
    text-decoration: none;
}

.jhs-brand__logo {
    flex: 0 0 auto;
    color: #2466bd;
    font-size: clamp(42px, 4vw, 58px);
    font-weight: 800;
    line-height: 1;
    letter-spacing: -2px;
}

.jhs-brand__divider {
    width: 2px;
    height: 64px;
    flex: 0 0 2px;
    background: #c9d8eb;
}

.jhs-brand__tagline {
    color: #344b6e;
    font-size: clamp(13px, 1.25vw, 18px);
    font-weight: 500;
    line-height: 1.6;
    white-space: nowrap;
}

/* ナビゲーション */
.jhs-nav {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-width: 0;
}
