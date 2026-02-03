<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Home</title>
</head>
<body>

<h1>مرحباً <?php echo $_SESSION["username"]; ?> 👋</h1>
<p>تم تسجيل الدخول بنجاح باستخدام PDO و Hash</p>

<a href="logout.php">تسجيل الخروج</a>

</body>
</html>
