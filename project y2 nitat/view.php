<?php
session_start();
include 'db_connect.php';

// 1. เช็คสิทธิ์: ต้องล็อกอินแล้ว และต้องมีสิทธิ์เป็น 'admin' เท่านั้นถึงจะเห็นปุ่มแก้ไข
$is_admin = isset($_SESSION['admin_login']) && $_SESSION['role'] === 'admin';

// 2. รับ ID มาจาก URL เพื่อดึงข้อมูลสมาชิก
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // ใช้ SQL ดึงข้อมูลเฉพาะสมาชิกที่มี ID ตรงตามที่ส่งมา
    $sql = "SELECT * FROM member WHERE ID = $id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
}

// ถ้าไม่มีข้อมูล (เช่น ใส่ ID มั่วมาบน URL) ให้หยุดทำงาน
if (!$row) {
    die("ไม่พบข้อมูลสมาชิกที่ต้องการดู");
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายละเอียดสมาชิก - <?php echo $row['Firstname']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f0f2f5; padding-bottom: 50px; }
        .profile-card { 
            background: white; 
            border-radius: 20px; 
            overflow: hidden; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: none;
            margin-top: 50px;
        }
        .profile-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0043a8 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }
        .info-section { padding: 30px; }
        .info-label { font-weight: 700; color: #6c757d; font-size: 0.9rem; text-transform: uppercase; }
        .info-value { font-size: 1.1rem; color: #212529; margin-bottom: 15px; border-bottom: 1px solid #f0f0f0; padding-bottom: 5px; }
        .section-title { 
            color: #0d6efd; 
            border-bottom: 2px solid #0d6efd; 
            display: inline-block; 
            margin-bottom: 20px; 
            padding-bottom: 5px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card profile-card">
                <div class="profile-header">
                    <i class="fas fa-user-circle fa-5x mb-3"></i>
                    <h2 class="mb-1"><?php echo $row['Firstname'] . " " . $row['Lastname']; ?></h2>
                    <span class="badge bg-light text-primary fs-6"><?php echo $row['MemberType']; ?></span>
                </div>

                <div class="info-section">
                    <div class="row">
                        <div class="col-12">
                            <h5 class="section-title"><i class="fas fa-info-circle me-2"></i>ข้อมูลทั่วไป</h5>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">รหัสสมาชิก (ID)</div>
                            <div class="info-value">#<?php echo $row['ID']; ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">เพศ</div>
                            <div class="info-value"><?php echo ($row['Gender'] == 'Male') ? 'ชาย' : 'หญิง'; ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">วันเกิด</div>
                            <div class="info-value"><?php echo $row['BirthDate']; ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">วันที่เริ่มเป็นสมาชิก</div>
                            <div class="info-value"><?php echo $row['JoinDate']; ?></div>
                        </div>

                        <div class="col-12 mt-4">
                            <h5 class="section-title"><i class="fas fa-envelope me-2"></i>การติดต่อ</h5>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">เบอร์โทรศัพท์</div>
                            <div class="info-value"><?php echo $row['Phone']; ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">อีเมล</div>
                            <div class="info-value"><?php echo $row['Email'] ?: '-'; ?></div>
                        </div>
                        <div class="col-12">
                            <div class="info-label">ที่อยู่</div>
                            <div class="info-value"><?php echo $row['Address']; ?></div>
                        </div>

                        <div class="col-12 mt-4">
                            <h5 class="section-title"><i class="fas fa-heartbeat me-2"></i>ข้อมูลสุขภาพ</h5>
                        </div>
                        <div class="col-md-4">
                            <div class="info-label">น้ำหนัก</div>
                            <div class="info-value"><?php echo $row['Weight']; ?> กก.</div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-label">ส่วนสูง</div>
                            <div class="info-value"><?php echo $row['Height']; ?> ซม.</div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-label">โรคประจำตัว</div>
                            <div class="info-value text-danger fw-bold"><?php echo $row['CongenitalDisease'] ?: 'ไม่มี'; ?></div>
                        </div>

                        <div class="col-12 mt-4">
                            <h5 class="section-title text-danger" style="border-color: #dc3545;"><i class="fas fa-exclamation-triangle me-2"></i>ติดต่อฉุกเฉิน</h5>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">ชื่อผู้ติดต่อ</div>
                            <div class="info-value"><?php echo $row['Emergencycontact']; ?></div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">เบอร์โทรฉุกเฉิน</div>
                            <div class="info-value text-danger fw-bold"><?php echo $row['Emergencyphone']; ?></div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                        <a href="index.php" class="btn btn-secondary px-4 shadow-sm">
                            <i class="fas fa-arrow-left me-2"></i>กลับหน้าหลัก
                        </a>
                        
                        <?php if ($is_admin): ?>
                            <a href="edit_form.php?id=<?php echo $row['ID']; ?>" class="btn btn-warning px-4 shadow-sm fw-bold">
                                <i class="fas fa-edit me-2"></i>แก้ไขข้อมูลนี้
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>