<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project y2 nitat"; // ใส่ชื่อฐานข้อมูลของคุณที่นี่

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("เชื่อมต่อล้มเหลว: " . $conn->connect_error);
}

// ตั้งค่าให้รองรับภาษาไทย
$conn->set_charset("utf8mb4");
?>