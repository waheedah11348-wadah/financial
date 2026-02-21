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
    <?php include('navbar.php');?>

<div class="container">
    <h1>📊 รายงานการเงิน</h1>

    <form id="financeForm">
        <input type="text" id="description" placeholder="รายการ" required>
        <input type="number" id="amount" placeholder="จำนวนเงิน" required>
        <select id="type">
            <option value="income">รายรับ</option>
            <option value="expense">รายจ่าย</option>
        </select>
        <button type="submit">เพิ่ม</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>รายการ</th>
                <th>ประเภท</th>
                <th>จำนวนเงิน (บาท)</th>
            </tr>
        </thead>
        <tbody id="financeTable"></tbody>
    </table>

    <div class="summary">
        <div>รวมรายรับ: <span id="totalIncome">0</span> บาท</div>
        <div>รวมรายจ่าย: <span id="totalExpense">0</span> บาท</div>
        <div>คงเหลือ: <span id="balance">0</span> บาท</div>
    </div>
</div>

<script>
let totalIncome = 0;
let totalExpense = 0;

document.getElementById("financeForm").addEventListener("submit", function(e){
    e.preventDefault();

    const desc = document.getElementById("description").value;
    const amount = parseFloat(document.getElementById("amount").value);
    const type = document.getElementById("type").value;

    const table = document.getElementById("financeTable");
    const row = document.createElement("tr");

    row.innerHTML = `
        <td>${desc}</td>
        <td class="${type}">${type === 'income' ? 'รายรับ' : 'รายจ่าย'}</td>
        <td class="${type}">${amount}</td>
    `;

    table.appendChild(row);

    if(type === "income"){
        totalIncome += amount;
    } else {
        totalExpense += amount;
    }

    document.getElementById("totalIncome").innerText = totalIncome;
    document.getElementById("totalExpense").innerText = totalExpense;
    document.getElementById("balance").innerText = totalIncome - totalExpense;

    document.getElementById("financeForm").reset();
});
</script>

</body>
</html> 