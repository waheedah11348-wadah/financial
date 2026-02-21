 <!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบการเงินหมู่บ้าน</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <!-- เมนูนำทาง -->
    <?php include('navbar.php');?>

    <!-- ส่วนเนื้อหา -->
    <div class="container mt-4">
        <div class="row g-4">
            <div class="col-sm-12 col-md-6 col-lg-3 text-center">
                <div class="card shadow-sm border-0 p-3">
                    <h1 class="text-success">150,000฿</h1>
                    <h5>รายรับรวมเดือนนี้</h5>
                </div>
            </div>

            <div class="col-sm-12 col-md-6 col-lg-3 text-center">
                <div class="card shadow-sm border-0 p-3">
                    <h1 class="text-danger">98,500฿</h1> 
                    <h5>รายจ่ายรวมเดือนนี้</h5>
                </div>
            </div>

            <div class="col-sm-12 col-md-6 col-lg-3 text-center">
                <div class="card shadow-sm border-0 p-3">
                    <h1 class="text-primary">51,500฿</h1>
                    <h5>ยอดคงเหลือสุทธิ</h5>
                </div>
            </div>

            <div class="col-sm-12 col-md-6 col-lg-3 text-center">
                <div class="card shadow-sm border-0 p-3">
                    <h1 class="text-warning">3</h1>
                    <h5>โครงการที่รอดำเนินการ</h5>
                </div>
            </div>
        </div>

        <!-- ตารางข้อมูลตัวอย่าง -->
        <div class="mt-5">
            <h4 class="mb-3">รายการเคลื่อนไหวล่าสุด</h4>
            <table class="table table-bordered table-striped">
                <thead class="table-success">
                    <tr>
                        <th>วันที่</th>
                        <th>รายการ</th>
                        <th>ประเภท</th>
                        <th>จำนวนเงิน (บาท)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>08/11/2025</td>
                        <td>เก็บค่าบำรุงหมู่บ้าน</td>
                        <td>รายรับ</td>
                        <td>5,000</td>
                    </tr>
                    <tr>
                        <td>07/11/2025</td>
                        <td>ซ่อมท่อประปา</td>
                        <td>รายจ่าย</td>
                        <td>2,800</td>
                    </tr>
                    <tr>
                        <td>05/11/2025</td>
                        <td>ค่าจัดงานวันชุมชน</td>
                        <td>รายจ่าย</td>
                        <td>3,200</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
