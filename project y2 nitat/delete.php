<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    die("คุณไม่มีสิทธิ์เข้าถึงหน้านี้!");
}
include 'db_connect.php'; // เชื่อมต่อฐานข้อมูล

// ตรวจสอบว่ามีการส่ง ID มาหรือไม่
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // คำสั่ง SQL สำหรับลบข้อมูล
    $sql = "DELETE FROM member WHERE ID = $id";

    if ($conn->query($sql) === TRUE) {
        // ลบสำเร็จ ให้เด้งกลับไปหน้าแรก (index.php)
        header("Location: index.php");
        exit();
    } else {
        echo "เกิดข้อผิดพลาดในการลบข้อมูล: " . $conn->error;
    }
} else {
    echo "ไม่พบรหัสที่ต้องการลบ";
}

$conn->close();
?>