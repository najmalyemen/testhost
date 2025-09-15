<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>مرحبا</title>
</head>
<body>
    <h2>مرحباً <?php echo $_SESSION['username']; ?> 👋</h2>
    <a href="logout.php">تسجيل الخروج</a>
</body>
</html>