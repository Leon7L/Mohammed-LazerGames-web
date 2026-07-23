<?php 
session_start(); 
// حماية الصفحة: إذا حاول زائر دخولها مباشرة يتم تحويله لصفحة الدخول
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != true) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة الإدارة - إضافة منتج</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* تنسيقات خاصة بصفحة الإضافة لتتناسب مع النمط الأسود والأصفر */
        .form-container {
            max-width: 500px;
            margin: 40px auto;
            background: #222;
            padding: 30px;
            border-radius: 10px;
            border: 1px solid #333;
        }
        .form-container input, .form-container textarea, .form-container select {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #444;
            background: #111;
            color: #fff;
            box-sizing: border-box;
        }
        .form-container input:focus, .form-container textarea:focus, .form-container select:focus {
            border-color: #FFD700;
            outline: none;
        }
        /* منطقة السحب والإفلات المحسنة */
        .drop-zone {
            border: 2px dashed #FFD700;
            padding: 25px;
            text-align: center;
            color: #FFD700;
            border-radius: 8px;
            background: #1a1a1a;
            cursor: pointer;
            margin-bottom: 15px;
        }
        .drop-zone input[type="file"] {
            display: none; /* إخفاء زر الاختيار التقليدي واستبداله بالمنطقة كاملة */
        }
        .form-container button {
            width: 100%;
            padding: 12px;
            background: #FFD700;
            border: none;
            color: #000;
            font-weight: bold;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }
        .form-container button:hover {
            background: #e6b800;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #fff;
            text-decoration: none;
        }
        .back-link:hover {
            color: #FFD700;
        }
    </style>
</head>
<body>

<header>
    <h1>صفحة الادارة </h1>
</header>

<div class="form-container">
    <h2 style="color: #FFD700; text-align: center; margin-top: 0;">إضافة منتج جديد</h2>
    <form action="insert.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="اسم المنتج أو الجهاز" required>
        <input type="number" name="price" placeholder="السعر بالدينار" required>
        <textarea name="description" placeholder="وصف المنتج ومواصفاته" rows="4"></textarea>
        
        <label style="color: #FFD700; display: block; margin-bottom: 5px;">تصنيف المنتج:</label>
        <select name="category">
            <option value="أجهزة">أجهزة</option>
            <option value="ألعاب">ألعاب</option>
            <option value="إكسسوارات">إكسسوارات</option>
        </select>
        
        <div class="drop-zone" onclick="document.getElementById('file-input').click()">
            <p style="margin: 0;">اسحب صورة الجهاز وإفلتها هنا</p>
            <p style="margin: 5px 0 0 0; font-size: 12px; color: #33b819;">أو اضغط لتصفح الملفات</p>
            <input type="file" name="image" id="file-input" required>
        </div>
        
        <button type="submit">حفظ المنتج ونشره</button>
    </form>
    
    <a href="index.php" class="back-link">العودة للمتجر الرئيسي</a>
</div>

<script>
    // تغيير نص منطقة السحب والإفلات عند اختيار صورة لتأكيد الرفع للمالك
    document.getElementById('file-input').addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            let filename = this.files[0].name;
            document.querySelector('.drop-zone p').textContent = "تم اختيار: " + filename;
            document.querySelector('.drop-zone p + p').style.display = 'none';
        }
    });
</script>

</body>
</html>