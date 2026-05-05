<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: login.php");
include 'config.php';
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $stmt = $conn->prepare("INSERT INTO expiry 
    (drug_name, batch_number, expiry_date) VALUES (?,?,?)");
    $stmt->bind_param('sss',
        $_POST['drug_name'],
        $_POST['batch_number'],
        $_POST['expiry_date']);
    $stmt->execute();}
?>
<html>
    <head>
     <link rel="stylesheet" href="dicor.css">
</head>
</html>
<div class="container">
         <h2>Recored Expiry drug</h2>
<form method="POST" class="form-box">
<div class="form-row"><label>Drug name:    </label><input type="text" name="drug_name" required></div>
<div class="form-row"><label>Drug Id:     </label><input type="number" name="drug_id" required></div>
<div class="form-row"><label>Batch number:</label><input type="text" name="batch_number" required></div>
<div class="form-row"><label>Date of expiry:</label><input type="date" name="expiry_date" required></div>
<div class="btn-group">
    <a href="dashboard.php" class="btn btn-back">Back</a>
    <button class="btn btn-login">➕ Add</button>
<a href="view_all.php" class="btn btn-view">👁️View All</a>

</div>
</form>
</div>