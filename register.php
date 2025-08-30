<?php
include 'db.php';

if (isset($_POST['register'])) {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name','$email','$password')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('تم إنشاء الحساب بنجاح!'); window.location='login.php';</script>";
    } else {
        echo "خطأ: " . mysqli_error($conn);
    }
}
?>


<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>تسجيل حساب</title>
</head>
<body>
  <h2>تسجيل حساب جديد</h2>
  <form method="POST">
    <input type="text" name="name" placeholder="الاسم" required><br>
    <input type="email" name="email" placeholder="البريد الإلكتروني" required><br>
    <input type="password" name="password" placeholder="كلمة المرور" required><br>
    <button type="submit" name="register">تسجيل</button>
  </form>
  <p>عندك حساب؟ <a href="login.php">تسجيل الدخول</a></p>
</body>
</html>
