<?php 
session_start(); 
include 'db.php'; 

// التحقق من إرسال معرف المنتج في الرابط
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$sql = "SELECT * FROM products WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

// إذا لم يتم العثور على المنتج
if (!$product) {
    echo "المنتج غير موجود! <a href='index.php'>العودة للمتجر</a>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['name']; ?> - التفاصيل</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* تنسيقات مخصصة لصفحة تفاصيل المنتج المفردة */
        .details-container {
            max-width: 800px;
            margin: 40px auto;
            background: #222;
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #333;
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }
        .details-image {
            flex: 1;
            min-width: 300px;
        }
        .details-image img {
            width: 100%;
            height: auto;
            max-height: 400px;
            object-fit: contain;
            border-radius: 10px;
            border: 1px solid #444;
        }
        .details-info {
            flex: 1;
            min-width: 300px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .details-info h2 {
            color: #FFD700;
            margin-top: 0;
            font-size: 28px;
        }
        .details-info .price {
            font-size: 22px;
            color: #fff;
            font-weight: bold;
            margin: 15px 0;
            background: #000;
            padding: 10px;
            border-inline-start: 4px solid #FFD700;
            border-radius: 4px;
        }
        .details-info .description {
            color: #ccc;
            line-height: 1.8;
            font-size: 16px;
            white-space: pre-line; /* للحفاظ على الأسطر الجديدة في الوصف كما كتبها المالك */
        }
        .order-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 25px;
            background: #FFD700;
            color: #000;
            font-weight: bold;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
            transition: 0.3s;
        }
        .order-btn:hover {
            background: #e6b800;
        }
    </style>
</head>
<body>

<header>
    <h1>LAZER GAMES</h1>
    <nav>
        <a href="index.php">العودة للمتجر الرئيسي</a> | 
        <a href="contact.php">اتصل بنا للطلب</a>
    </nav>
</header>

<div class="details-container">
    <div class="details-image">
        <img src="uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
    </div>
    
    <div class="details-info">
        <h2><?php echo $product['name']; ?></h2>
        <p style="color: #aaa; margin: 0;">التصنيف: <?php echo $product['category']; ?></p>
        <div class="price">السعر: <?php echo number_format($product['price']); ?> د.ع</div>
        
        <h3 style="color: #FFD700; margin-bottom: 5px;">وصف المنتج:</h3>
        <p class="description"><?php echo $product['description']; ?></p>
        
        <a href="contact.php" class="order-btn">اطلب الجهاز الآن عبر واتساب</a>
    </div>
</div>

</body>
</html>