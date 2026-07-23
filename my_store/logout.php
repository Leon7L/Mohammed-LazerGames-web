<?php
session_start(); // ابدأ الجلسة
session_unset(); // مسح كل بيانات الجلسة
session_destroy(); // تدمير الجلسة تماماً
header("Location: index.php"); // العودة لصفحة المتجر
exit();
?>