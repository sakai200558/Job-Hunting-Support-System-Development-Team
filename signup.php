<?php
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $studentNumber = trim($_POST['student_number'] ?? '');
    $className = trim($_POST['class_name'] ?? '');

    if ($username === '' || $password === '' || $name === '') {
        $message = 'ログインID、パスワード、氏名を入力してください。';
    } else {
        $message = '入力内容を受け取りました。';
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>学生ユーザー登録</title>
</head>
<body>
    <h1>学生ユーザー登録</h1>

    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>

    <form method="post">
        <p><label>ログインID（必須）<br>
            <input name="username" autocomplete="username" required>
        </label></p>

        <p><label>パスワード（必須）<br>
            <input type="password" name="password" autocomplete="new-password" required>
        </label></p>

        <p><label>氏名（必須）<br>
            <input name="name" autocomplete="name" required>
        </label></p>

        <p><label>学籍番号（任意）<br>
            <input name="student_number">
        </label></p>

        <p><label>クラス名（任意）<br>
            <input name="class_name">
        </label></p>

        <button type="submit">登録する</button>
    </form>
</body>
</html>