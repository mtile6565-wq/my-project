<?php
session_start();
include 'config.php';
$sales_count = $conn->query("SELECT COUNT(*) as t FROM sales")->fetch_assoc()['t'];
$sales_qty   = $conn->query("SELECT SUM(quantity) as t FROM sales")->fetch_assoc()['t'];
$sales_amt   = $conn->query("SELECT SUM(price) as t FROM sales")->fetch_assoc()['t'];
$pres_count  = $conn->query("SELECT COUNT(*) as t FROM prescription")->fetch_assoc()['t'];
$pres_qty    = $conn->query("SELECT SUM(quantity) as t FROM prescription")->fetch_assoc()['t'];
$exp_count   = $conn->query("SELECT COUNT(*) as t FROM expiry")->fetch_assoc()['t'];
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="dicor.css">
<style>
body {
    background: linear-gradient(120deg, #e3f2fd, #fce4ec);
    font-family: Arial, sans-serif;
}
.report-header {
    text-align: center;
    margin-bottom: 15px;
}
.report-header h2 {
    color: #0d47a1;
    font-size: 22px;
}
.report-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 15px;
}
.report-card {
    background: white;
    border-radius: 12px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    transition: 0.2s;
}
.report-card:hover {
    transform: translateY(-3px);
}
.sales { border-top: 5px solid #43a047; }
.pres  { border-top: 5px solid #8e24aa; }
.exp   { border-top: 5px solid #e53935; }
.report-card h3 {
    margin-bottom: 8px;
    font-size: 16px;
}
.value {
    font-size: 20px;
    font-weight: bold;
    margin: 4px 0;
}
.label {
    font-size: 12px;
    color: #666;
}
.top-bar {
    margin-bottom: 10px;
}
</style>
</head>
<body>
<div class="container">
<div class="report-header">
            <h2>General Report for Performed action</h2>
</div>
<div class="report-grid">
<div class="report-card sales">
    <h3>💰 Sales</h3>
    <div class="value"><?= $sales_count ?></div>
    <div class="label">Records</div>
    <div class="value"><?= $sales_qty ?: 0 ?></div>
    <div class="label">Quantity Sold</div>
    <div class="value"><?= $sales_amt ?: 0 ?></div>
    <div class="label">Total Amount</div>
</div>
<div class="report-card pres">
    <h3>💊 Prescription</h3>
    <div class="value"><?= $pres_count ?></div>
    <div class="label">Records</div>
    <div class="value"><?= $pres_qty ?: 0 ?></div>
    <div class="label">Quantity</div>
</div>
<div class="report-card exp">
    <h3>⏳ Expiry</h3>
    <div class="value"><?= $exp_count ?></div>
    <div class="label">Expired Drugs</div>
</div>
</div>
</div>
    <p style="float:center;text-align:center;"><a href="dashboard.php" class="btn btn-back small-btn">Back</a></p>

</body>
</html>