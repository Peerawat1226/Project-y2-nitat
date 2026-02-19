<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    die("คุณไม่มีสิทธิ์เข้าถึงหน้านี้!");
}
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['ID'];
    
    // รับค่าให้ครบ 13-14 ฟิลด์ (ไม่รวม ID และ JoinDate)
    $sql = "UPDATE member SET 
            Firstname = '".$_POST['Firstname']."', 
            Lastname = '".$_POST['Lastname']."', 
            Gender = '".$_POST['Gender']."', 
            BirthDate = '".$_POST['BirthDate']."', 
            Phone = '".$_POST['Phone']."', 
            Email = '".$_POST['Email']."', 
            Address = '".$_POST['Address']."', 
            MemberType = '".$_POST['MemberType']."', 
            Weight = '".$_POST['Weight']."', 
            Height = '".$_POST['Height']."', 
            CongenitalDisease = '".$_POST['CongenitalDisease']."', 
            Emergencycontact = '".$_POST['Emergencycontact']."', 
            Emergencyphone = '".$_POST['Emergencyphone']."' 
            WHERE ID = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}
?>