<?php
session_start();

// 1. ระบบรักษาความปลอดภัย: ถ้าไม่ใช่ Admin ให้เด้งกลับหน้าแรก (Index) ทันที
if (!isset($_SESSION['admin_login']) || $_SESSION['admin_login'] !== true) {
    header("Location: index.php");
    exit();
}

include 'db_connect.php';

// รับ ID มาจาก URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // ใช้รหัส ID ในการดึงข้อมูลเดิมออกมาแสดงในฟอร์ม
    $sql = "SELECT * FROM member WHERE ID = $id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
}

if (!$row) {
    die("ไม่พบข้อมูลสมาชิกที่ต้องการแก้ไข");
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลสมาชิก - <?php echo $row['Firstname']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f0f2f5; }
        .container { 
            max-width: 800px; 
            margin-top: 50px; 
            margin-bottom: 50px;
            background: white; 
            padding: 40px; 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
        }
        .form-label { font-weight: 600; color: #495057; }
        .header-title { border-left: 5px solid #ffc107; padding-left: 15px; margin-bottom: 30px; }
        .section-divider { border-top: 2px dashed #eee; margin: 30px 0; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-title">
        <h2 class="fw-bold text-dark"><i class="fas fa-user-edit me-2"></i>แก้ไขข้อมูลสมาชิก</h2>
        <p class="text-muted">กำลังจัดการข้อมูลของสมาชิกหมายเลข: <strong>#<?php echo $row['ID']; ?></strong></p>
    </div>

    <form action="update.php" method="POST">
        <input type="hidden" name="ID" value="<?php echo $row['ID']; ?>">

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">ชื่อ</label>
                <input type="text" name="Firstname" class="form-control" value="<?php echo $row['Firstname']; ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">นามสกุล</label>
                <input type="text" name="Lastname" class="form-control" value="<?php echo $row['Lastname']; ?>" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">เพศ</label>
                <select name="Gender" class="form-select">
                    <option value="Male" <?php if($row['Gender'] == 'Male') echo 'selected'; ?>>ชาย</option>
                    <option value="Female" <?php if($row['Gender'] == 'Female') echo 'selected'; ?>>หญิง</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">วันเกิด</label>
                <input type="date" name="BirthDate" class="form-control" value="<?php echo $row['BirthDate']; ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">ประเภทสมาชิก</label>
                <select name="MemberType" class="form-select">
                    <option value="ธรรมดา" <?php if($row['MemberType'] == 'ธรรมดา') echo 'selected'; ?>>ธรรมดา</option>
                    <option value="VIP" <?php if($row['MemberType'] == 'VIP') echo 'selected'; ?>>VIP</option>
                </select>
            </div>

            <div class="section-divider"></div>

            <div class="col-md-6">
                <label class="form-label">เบอร์โทรศัพท์</label>
                <input type="text" name="Phone" class="form-control" value="<?php echo $row['Phone']; ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">อีเมล</label>
                <input type="email" name="Email" class="form-control" value="<?php echo $row['Email']; ?>">
            </div>
            <div class="col-12">
                <label class="form-label">ที่อยู่</label>
                <textarea name="Address" class="form-control" rows="2"><?php echo $row['Address']; ?></textarea>
            </div>

            <div class="section-divider"></div>

            <div class="col-md-3">
                <label class="form-label">น้ำหนัก (กก.)</label>
                <input type="number" step="0.01" name="Weight" class="form-control" value="<?php echo $row['Weight']; ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">ส่วนสูง (ซม.)</label>
                <input type="number" step="0.01" name="Height" class="form-control" value="<?php echo $row['Height']; ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">โรคประจำตัว</label>
                <input type="text" name="CongenitalDisease" class="form-control" value="<?php echo $row['CongenitalDisease']; ?>">
            </div>

            <div class="col-12 mt-4 p-3 bg-light rounded border border-warning">
                <h5 class="text-danger fw-bold mb-3"><i class="fas fa-phone-alt me-2"></i>กรณีฉุกเฉิน</h5>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">ผู้ติดต่อฉุกเฉิน</label>
                        <input type="text" name="Emergencycontact" class="form-control" value="<?php echo $row['Emergencycontact']; ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">เบอร์โทรฉุกเฉิน</label>
                        <input type="text" name="Emergencyphone" class="form-control" value="<?php echo $row['Emergencyphone']; ?>">
                    </div>
                </div>
            </div>

            <div class="col-12 mt-5 d-flex gap-2">
                <button type="submit" class="btn btn-warning btn-lg px-5 shadow-sm fw-bold">
                    <i class="fas fa-save me-2"></i>บันทึกการแก้ไข
                </button>
                <a href="index.php" class="btn btn-outline-secondary btn-lg px-4">
                    <i class="fas fa-times me-2"></i>ยกเลิก
                </a>
            </div>
        </div>
    </form>
</div>

</body>
</html>