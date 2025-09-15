<?php
$host = "localhost";
$user = "root";   // اسم مستخدم MySQL
$pass = "";       // كلمة مرور MySQL
$db   = "login_db";

// الاتصال بدون تحديد قاعدة البيانات
$conn = new mysqli($host, $user, $pass);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// إنشاء قاعدة البيانات إذا لم تكن موجودة
$sql = "CREATE DATABASE IF NOT EXISTS $db";
$conn->query($sql);

// اختيار قاعدة البيانات
$conn->select_db($db);

// إنشاء جدول المستخدمين
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)";
$conn->query($sql);

// إضافة مستخدم افتراضي (admin/12345) إذا لم يكن موجود
$sql = "INSERT IGNORE INTO users (id, username, password) 
        VALUES (1, 'admin', MD5('12345'))";
$conn->query($sql);

// ملاحظة: الآن $conn صالح للاستخدام في باقي الصفحات
?>