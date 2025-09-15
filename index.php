<?php
session_start();
include("config.php"); // بدل db.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = md5($_POST['password']); // تشفير كلمة المرور

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['username'] = $username;
        header("Location: welcome.php");
        exit();
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة!";
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
</head>
<body>
    <h2>صفحة تسجيل الدخول</h2>
    <form method="POST" action="">
        <label>اسم المستخدم:</label>
        <input type="text" name="username" required><br><br>

        <label>كلمة المرور:</label>
        <input type="password" name="password" required><br><br>

        <button type="submit">دخول</button>
    </form>
    <p style="color:red;">
        <?php if (isset($error)) echo $error; ?>
    </p>
</body>
</html>