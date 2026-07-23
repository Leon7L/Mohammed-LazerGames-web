<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    
    // معالجة رفع الصورة
    $image_name = $_FILES['image']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($image_name);
    move_uploaded_file($_FILES['image']['tmp_name'], $target_file);

    $sql = "INSERT INTO products (name, price, description, category, image) 
            VALUES ('$name', '$price', '$description', '$category', '$image_name')";

    if (mysqli_query($conn, $sql)) {
        echo "تم الإضافة بنجاح! <a href='admin.php'>إضافة منتج آخر</a>";
    } else {
        echo "خطأ: " . mysqli_error($conn);
    }
}
?>