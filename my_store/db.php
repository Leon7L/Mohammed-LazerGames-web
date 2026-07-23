<?php session_start(); ?>
<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "store_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("فشل الاتصال: " . mysqli_connect_error());
}
?>