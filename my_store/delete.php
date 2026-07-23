<?php
session_start();
include 'db.php';

// التأكد من أن الذي يحاول الحذف هو المالك
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == true) {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        // حذف المنتج من قاعدة البيانات
        $sql = "DELETE FROM products WHERE id = '$id'";
        mysqli_query($conn, $sql);
    }
}

// العودة للمتجر فوراً بعد الحذف
header("Location: index.php");
exit();
?>