<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: login.php");
include 'config.php';
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $stmt = $conn->prepare("INSERT INTO prescription 
    (patient_name, drug_name, quantity, date) VALUES (?,?,?,?)");
    $stmt->bind_param('ssis',
        $_POST['patient_name'],
        $_POST['drug_name'],
        $_POST['quantity'],
        $_POST['date'] );
    $stmt->execute();}
?>
<html>
    <head>
     <link rel="stylesheet" href="dicor.css">
</head>
</html>
<div class="container">
            <h2>Drug Prescription form</h2>
<form method="POST" class="form-box">
<div class="form-row"><label>Patient name:</label><input type="text" name="patient_name" required></div>
<div class="form-row"><label>Drug:</label><input type="text" name="drug_name" required></div>
<div class="form-row"><label>Qty;</label><input type="number" name="quantity" required></div>
<div class="form-row"><label>Date of prescription:</label><input type="date" name="date" required></div>
<div class="btn-group">
<a href="dashboard.php" class="btn btn-back">Back</a>
<button class="btn btn-login">➕ Add</button>
<a href="view_all.php" class="btn btn-view">👁️View All</a>
</div>
</form>
</div>