<?php
session_start();
include 'db_connect.php';

// เช็คว่า "มีการล็อกอินหรือไม่" (ไม่ว่าจะเป็น admin หรือ user)
$is_loggedin = isset($_SESSION['admin_login']);

// เช็คว่า "เป็น Admin หรือไม่" (เอาไว้โชว์ปุ่ม เพิ่ม/แก้ไข/ลบ)
$is_admin = ($is_loggedin && $_SESSION['role'] === 'admin');
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการสมาชิก</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f8f9fa; }
        .container-custom { margin-top: 50px; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .table thead { background-color: #0d6efd; color: white; }
        .btn-action { margin-right: 5px; }
        .login-status { font-size: 0.9rem; color: #666; }
    </style>
</head>
<body>

<div class="container container-custom">
    <div class="text-end mb-2">
    <?php if ($is_loggedin): ?>
        <span class="badge bg-primary mb-2">
            สวัสดีคุณ: <?php echo $_SESSION['username']; ?> 
            (สิทธิ์: <?php echo ($_SESSION['role'] === 'admin') ? 'ผู้ดูแลระบบ' : 'สมาชิกทั่วไป'; ?>)
        </span>
        <br>
        <a href="logout.php" class="btn btn-sm btn-outline-danger">ออกจากระบบ</a>
    <?php else: ?>
        <a href="login.php" class="btn btn-sm btn-outline-secondary">เข้าสู่ระบบ (สำหรับ Admin)</a>
    <?php endif; ?>
</div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary fw-bold">รายชื่อสมาชิก</h2>
        <?php if ($is_admin): ?>
            <a href="add_form.php" class="btn btn-success btn-lg shadow-sm">+ เพิ่มสมาชิกใหม่</a>
        <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th width="30%">ชื่อ-นามสกุล</th>
                    <th width="20%">เบอร์โทร</th>
                    <th width="15%">ประเภท</th>
                    <th width="30%" class="text-center">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM member";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) { 
                ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?php echo $row["ID"]; ?></span></td>
                        <td class="fw-bold"><?php echo $row["Firstname"] . " " . $row["Lastname"]; ?></td>
                        <td><?php echo $row["Phone"]; ?></td>
                        <td><span class="badge bg-info text-dark"><?php echo $row["MemberType"]; ?></span></td>
                        <td class="text-center">
                            <a href="view.php?id=<?php echo $row['ID']; ?>" class="btn btn-sm btn-outline-primary btn-action">ดูรายละเอียด</a>
                            
                            <?php if ($is_admin): ?>
                                <a href="edit_form.php?id=<?php echo $row['ID']; ?>" class="btn btn-sm btn-warning btn-action">แก้ไข</a>
                                <a href="delete.php?id=<?php echo $row['ID']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('ยืนยันการลบ?')">ลบ</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center py-4 text-muted'>ยังไม่มีข้อมูลในระบบ</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>