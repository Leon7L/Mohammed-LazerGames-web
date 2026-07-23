<?php 
session_start(); 
include 'db.php'; 
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>LAZER GAMES</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* جعل كرت المنتج قابلاً للنقر بالكامل بشكل مريح */
        .product-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }
    </style>
</head>
<body>

<header>
    <h1>LAZER GAMES</h1>
    <nav>
        <a href="index.php">الكل</a> | 
        <a href="index.php?cat=أجهزة">أجهزة</a> | 
        <a href="index.php?cat=ألعاب">ألعاب</a> | 
        <a href="index.php?cat=إكسسوارات">إكسسوارات</a> |
        <a href="contact.php">اتصل بنا</a>
        
        <?php if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] == false): ?>
            | <a href="login.php" style="color: #FFD700;">تسجيل دخول للموظفين</a>
        <?php endif; ?>

        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == true): ?>
            | <a href="admin.php" style="color: #FFD700;">إضافة منتج</a>
            | <a href="logout.php" style="color: #ff6666;">تسجيل الخروج</a>
        <?php endif; ?>
    </nav>
</header>

<form method="GET" style="text-align:center; margin: 20px;">
    <input type="text" name="search" placeholder="ابحث عن منتج...">
    <button type="submit">بحث</button>
</form>

<div class="container">
    <?php
    $sql = "SELECT * FROM products WHERE 1=1";
    
    if (isset($_GET['cat']) && $_GET['cat'] != '') {
        $cat = mysqli_real_escape_string($conn, $_GET['cat']);
        $sql .= " AND category = '$cat'";
    }
    
    if (isset($_GET['search']) && $_GET['search'] != '') {
        $search = mysqli_real_escape_string($conn, $_GET['search']);
        $sql .= " AND name LIKE '%$search%'";
    }

    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='product-card'>";
        // رابط يحيط بمحتوى المنتج ليفتح صفحته الخاصة عند الضغط عليه
        echo "<a href='product-details.php?id=" . $row['id'] . "' class='product-link'>";
        echo "<img src='uploads/" . $row['image'] . "'>";
        echo "<h3>" . $row['name'] . "</h3>";
        // تعديل العملة هنا إلى د.ع وتنسيق الرقم بفاصلة الآلاف
        echo "<p class='price'>السعر: " . number_format($row['price']) . " د.ع</p>";
        echo "<p>التصنيف: " . $row['category'] . "</p>";
        echo "</a>";
        
        if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == true) {
            echo "<a href='delete.php?id=" . $row['id'] . "' onclick='return confirm(\"هل أنت متأكد من الحذف؟\");' style='background: #e74c3c; color: #fff;'>حذف المنتج</a>";
        }
        echo "</div>";
    }
    ?>
</div>

</body>
</html>