<?php
session_start();
include 'db_connect.php';

// รับค่าจากฟอร์ม Login
$user_input = $_POST['username'];
$pass_input = $_POST['password'];

// ค้นหาในตาราง user (ชื่อตารางต้องตรงกับใน phpMyAdmin นะครับ)
$sql = "SELECT * FROM user WHERE username = '$user_input' AND password = '$pass_input'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // ถ้าเจอข้อมูล
    $row = $result->fetch_assoc();
    
    // บันทึกค่าลง Session เพื่อเอาไปใช้หน้าอื่น
    $_SESSION['admin_login'] = true;
    $_SESSION['role'] = $row['role']; // ค่านี้จะได้ 'admin' หรือ 'user' ตามที่คุณตั้ง ENUM ไว้
    $_SESSION['username'] = $row['username'];

    header("Location: index.php");
} else {
    // ถ้าไม่เจอข้อมูล หรือรหัสผิด
    echo "<script>alert('Username หรือ Password ไม่ถูกต้อง!'); window.history.back();</script>";
}
?>