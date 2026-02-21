<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บัญชีรายจ่าย - ระบบการเงินหมู่บ้าน</title>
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
                    <li class="nav-item"><a class="nav-link" href="user.php">บัญชีรายรับ</a></li>
                    <li class="nav-item"><a class="nav-link active" href="expenses.php">บัญชีรายจ่าย</a></li>
                    <li class="nav-item"><a class="nav-link" href="system.php">รายงานการเงิน</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ส่วนเนื้อหา -->
    <div class="container mt-5">

        <h3 class="text-success mb-4 text-center">📤 บัญชีรายจ่ายหมู่บ้าน</h3>

        <!-- ฟอร์มบันทึกรายจ่าย -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-success text-white">
                บันทึกรายจ่ายใหม่
            </div>
            <div class="card-body">
                <form action="save_expense.php" method="post">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">วันที่</label>
                            <input type="date" class="form-control" name="expense_date" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">รายการ</label>
                            <input type="text" class="form-control" name="expense_name" placeholder="เช่น ค่าน้ำประปา" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">จำนวนเงิน (บาท)</label>
                            <input type="number" class="form-control" name="expense_amount" min="0" required>
                        </div>
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-success">บันทึกข้อมูล</button>
                        <button type="reset" class="btn btn-secondary">ล้างข้อมูล</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ตารางรายจ่ายล่าสุด -->
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <strong>รายการรายจ่ายล่าสุด</strong>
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
                            <td>10/11/2025</td>
                            <td>ค่าซ่อมไฟถนน</td>
                            <td>3,500</td>
                        </tr>
                        <tr>
                            <td>07/11/2025</td>
                            <td>ค่าน้ำประปาส่วนกลาง</td>
                            <td>2,000</td>
                        </tr>
                        <tr>
                            <td>03/11/2025</td>
                            <td>ค่าจัดกิจกรรมวันสำคัญ</td>
                            <td>4,800</td>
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