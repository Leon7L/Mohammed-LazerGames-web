<?php
session_start(); // ضروري جداً في بداية كل صفحة تستخدم الجلسات

// كلمة المرور التي نحددها للمالك (يمكنك تغييرها لاحقاً)
$admin_password = "Hme345f"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST['password'] == $admin_password) {
        $_SESSION['is_admin'] = true; // هنا نعطي المتصفح "هوية" المالك
        header("Location: index.php"); // تحويل المالك تلقائياً للمتجر
        exit();
    } else {
        $error = "كلمة المرور غير صحيحة!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>دخول المالك</title>
</head>
<body>
    <h2>تسجيل دخول المالك</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    
    <form method="POST">
        <input type="password" name="password" placeholder="أدخل كلمة المرور" required>
        <button type="submit">تسجيل الدخول</button>
    </form>
    <br>
    <a href="index.php">العودة للمتجر</a>
</body>
</html>