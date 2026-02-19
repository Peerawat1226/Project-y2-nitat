<?php
include 'db_connect.php';

// รับค่าจากฟอร์ม
$fname = $_POST['Firstname'];
$lname = $_POST['Lastname'];
$gender = $_POST['Gender'];
$bdate = $_POST['BirthDate'];
$phone = $_POST['Phone'];
$email = $_POST['Email'];
$addr  = $_POST['Address'];
$mtype = $_POST['MemberType'];
$weight = $_POST['Weight'];
$height = $_POST['Height'];
$disease = $_POST['CongenitalDisease'];
$e_contact = $_POST['Emergencycontact'];
$e_phone = $_POST['Emergencyphone'];

// คำสั่ง SQL สำหรับเพิ่มข้อมูล
$sql = "INSERT INTO member (Firstname, Lastname, Gender, BirthDate, Phone, Email, Address, JoinDate, MemberType, Weight, Height, CongenitalDisease, Emergencycontact, Emergencyphone) 
        VALUES ('$fname', '$lname', '$gender', '$bdate', '$phone', '$email', '$addr', NOW(), '$mtype', '$weight', '$height', '$disease', '$e_contact', '$e_phone')";

if ($conn->query($sql) === TRUE) {
    echo "บันทึกเรียบร้อย!";
    header("Location: index.php"); // บันทึกเสร็จให้เด้งกลับหน้าแรก
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>