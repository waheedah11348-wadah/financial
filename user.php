<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บัญชีรายรับ - ระบบการเงินหมู่บ้าน</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <!-- เมนูนำทาง -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="image/logo.jpg" height="40px" alt="โลโก้">
                ระบบการเงินหมู่บ้าน
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">หน้าหลัก</a></li>
                    <li class="nav-item"><a class="nav-link active" href="user.php">บัญชีรายรับ</a></li>
                    <li class="nav-item"><a class="nav-link" href="expenses.php">บัญชีรายจ่าย</a></li>
                    <li class="nav-item"><a class="nav-link" href="system.php">รายงานการเงิน</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ส่วนเนื้อหา -->
    <div class="container mt-5">

        <h3 class="text-success mb-4 text-center">📥 บัญชีรายรับหมู่บ้าน</h3>

        <!-- ฟอร์มบันทึกรายรับ -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-success text-white">
                บันทึกรายรับใหม่
            </div>
            <div class="card-body">
                <form action="save_income.php" method="post">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">วันที่</label>
                            <input type="date" class="form-control" name="income_date" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">รายการ</label>
                            <input type="text" class="form-control" name="income_name" placeholder="เช่น ค่าบำรุงหมู่บ้าน" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">จำนวนเงิน (บาท)</label>
                            <input type="number" class="form-control" name="income_amount" min="0" required>
                        </div>
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-success">บันทึกข้อมูล</button>
                        <button type="reset" class="btn btn-secondary">ล้างข้อมูล</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ตารางรายรับล่าสุด -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <strong>รายการรายรับล่าสุด</strong>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-success">
                        <tr>
                            <th>วันที่</th>
                            <th>รายการ</th>
                            <th>จำนวนเงิน (บาท)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>08/11/2025</td>
                            <td>เก็บค่าบำรุงหมู่บ้าน</td>
                            <td>5,000</td>
                        </tr>
                        <tr>
                            <td>05/11/2025</td>
                            <td>รายได้จากการขายขยะรีไซเคิล</td>
                            <td>1,200</td>
                        </tr>
                        <tr>
                            <td>02/11/2025</td>
                            <td>เงินสนับสนุนจาก อบต.</td>
                            <td>20,000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
