<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ログイン｜就活サポートシステム</title>
</head>
<body>
    <h1>ログイン</h1>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <p>入力を受け取りました。ログイン認証は準備中です。</p>
    <?php endif; ?>

    <form method="post">
        <p>
            <label>ログインID<br>
                <input type="text" name="username" autocomplete="username" required>
            </label>
        </p>

        <p>
            <label>パスワード<br>
                <input type="password" name="password" autocomplete="current-password" required>
            </label>
        </p>

        <button type="submit">ログイン</button>
    </form>

    <p><a href="signup.php">学生ユーザー登録はこちら</a></p>
</body>
</html>