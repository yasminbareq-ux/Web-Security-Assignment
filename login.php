<?php
session_start();
require "config.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email    = $_POST["email"];
    $password = $_POST["password"];

    $salt = "abc123";
    $hashedPassword = md5($password . $salt);

    $sql = "SELECT * FROM users WHERE email = :email AND password = :password";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":password", $hashedPassword);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: home.php");
        exit;
    } else {
        $message = "بيانات الدخول غير صحيحة ❌";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
body{font-family:Arial;background:#f4f4f4}
.box{width:300px;margin:100px auto;padding:20px;background:#fff;border-radius:5px}
input,button{width:100%;padding:10px;margin-top:10px}
button{background:#007bff;color:#fff;border:none}
</style>
</head>
<body>

<div class="box">
<h3>تسجيل الدخول</h3>

<form method="post">
<input type="email" name="email" placeholder="البريد الإلكتروني">
<input type="password" name="password" placeholder="كلمة المرور">
<button type="submit">دخول</button>
</form>

<p><?php echo $message; ?></p>
<a href="register.php">إنشاء حساب</a>
</div>

</body>
</html>
