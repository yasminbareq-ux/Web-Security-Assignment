
<?php
require "config.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $email    = $_POST["email"];
    $password = $_POST["password"];

    if ($username != "" && $email != "" && $password != "") {

        $salt = "abc123";
        $hashedPassword = md5($password . $salt);

        $sql = "INSERT INTO users (username, email, password)
                VALUES (:username, :email, :password)";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hashedPassword);

        if ($stmt->execute()) {
            $message = "تم إنشاء الحساب بنجاح ✅";
        } else {
            $message = "حدث خطأ ❌";
        }
    } else {
        $message = "يرجى تعبئة جميع الحقول";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Register</title>
<style>
body{font-family:Arial;background:#f4f4f4}
.box{width:300px;margin:100px auto;padding:20px;background:#fff;border-radius:5px}
input,button{width:100%;padding:10px;margin-top:10px}
button{background:#28a745;color:#fff;border:none}
</style>
</head>
<body>

<div class="box">
<h3>إنشاء حساب</h3>

<form method="post">
<input type="text" name="username" placeholder="اسم المستخدم">
<input type="email" name="email" placeholder="البريد الإلكتروني">
<input type="password" name="password" placeholder="كلمة المرور">
<button type="submit">تسجيل</button>
</form>

<p><?php echo $message; ?></p>
<a href="login.php">تسجيل الدخول</a>
</div>

</body>
</html>
