<?php
session_start();
include 'config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="dicor.css">
</head>
<body>
<div class="container">
              <h2>👁️All Records</h2>
            <h3>Drug Sales records</h3>
<table class="table-data">
<tr>
<th>ID</th><th>Drug</th><th>Batch</th><th>Qty</th><th>Price</th><th>Date</th>
</tr>
<?php 
$s = $conn->query("SELECT * FROM sales"); 
while($r = $s->fetch_assoc()):
?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= htmlspecialchars($r['drug_name']) ?></td>
<td><?= htmlspecialchars($r['batch_number']) ?></td>
<td><?= $r['quantity'] ?></td>
<td><?= $r['price'] ?></td>
<td><?= $r['sold_date'] ?></td>
</tr>
<?php endwhile; ?>
</table>
            <h3> Drug Prescription records</h3>
<table class="table-data">
<tr>
<th>ID</th><th>Patient</th><th>Drug</th><th>Qty</th><th>Date</th>
</tr>
<?php 
$p = $conn->query("SELECT * FROM prescription"); 
while($r = $p->fetch_assoc()):
?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= htmlspecialchars($r['patient_name']) ?></td>
<td><?= htmlspecialchars($r['drug_name']) ?></td>
<td><?= $r['quantity'] ?></td>
<td><?= $r['date'] ?></td>
</tr>
<?php endwhile; ?>
</table>
           <h3>Drug Expiry Records</h3>
<table class="table-data">
<tr>
<th>ID</th><th>Drug</th><th>Batch</th><th>Expiry Date</th>
</tr>
<?php 
$e = $conn->query("SELECT * FROM expiry"); 
while($r = $e->fetch_assoc()):
?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= htmlspecialchars($r['drug_name']) ?></td>
<td><?= htmlspecialchars($r['batch_number']) ?></td>
<td><?= $r['expiry_date'] ?></td>
</tr>
<?php endwhile; ?>
</table>
<div class="top-bar">
    <a href="sales.php" class="btn btn-back small-btn">Back</a>
</body>
</html>