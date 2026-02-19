<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มสมาชิกใหม่</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;700&display=swap" rel="stylesheet">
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
        .header-title { border-left: 5px solid #0d6efd; padding-left: 15px; margin-bottom: 30px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-title">
        <h2 class="fw-bold">เพิ่มสมาชิกใหม่</h2>
        <p class="text-muted">กรุณากรอกข้อมูลสมาชิกให้ครบถ้วน</p>
    </div>

    <form action="insert.php" method="POST">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">ชื่อ</label>
                <input type="text" name="Firstname" class="form-control" placeholder="กรอกชื่อจริง" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">นามสกุล</label>
                <input type="text" name="Lastname" class="form-control" placeholder="กรอกนามสกุล" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">เพศ</label>
                <select name="Gender" class="form-select">
                    <option value="Male">ชาย</option>
                    <option value="Female">หญิง</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">วันเกิด</label>
                <input type="date" name="BirthDate" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">ประเภทสมาชิก</label>
                <select name="MemberType" class="form-select">
                    <option value="ธรรมดา">ธรรมดา</option>
                    <option value="VIP">VIP</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">เบอร์โทรศัพท์</label>
                <input type="text" name="Phone" class="form-control" placeholder="08x-xxx-xxxx">
            </div>
            <div class="col-md-6">
                <label class="form-label">อีเมล</label>
                <input type="email" name="Email" class="form-control" placeholder="example@mail.com">
            </div>

            <div class="col-12">
                <label class="form-label">ที่อยู่</label>
                <textarea name="Address" class="form-control" rows="2" placeholder="กรอกที่อยู่ปัจจุบัน"></textarea>
            </div>

            <div class="col-md-3">
                <label class="form-label">น้ำหนัก (กก.)</label>
                <input type="number" step="0.01" name="Weight" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">ส่วนสูง (ซม.)</label>
                <input type="number" step="0.01" name="Height" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">โรคประจำตัว</label>
                <input type="text" name="CongenitalDisease" class="form-control" placeholder="ไม่มีให้เว้นว่าง">
            </div>

            <hr class="my-4">
            <h5 class="text-danger fw-bold mb-3">กรณีฉุกเฉิน</h5>
            
            <div class="col-md-6">
                <label class="form-label">ผู้ติดต่อฉุกเฉิน</label>
                <input type="text" name="Emergencycontact" class="form-control" placeholder="ชื่อบุคคลที่ติดต่อได้">
            </div>
            <div class="col-md-6">
                <label class="form-label">เบอร์โทรฉุกเฉิน</label>
                <input type="text" name="Emergencyphone" class="form-control" placeholder="เบอร์โทรติดต่อฉุกเฉิน">
            </div>

            <div class="col-12 mt-5 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-lg px-5 shadow-sm">บันทึกข้อมูลสมาชิก</button>
                <a href="index.php" class="btn btn-outline-secondary btn-lg px-4">ยกเลิก</a>
            </div>
        </div>
    </form>
</div>

</body>
</html>