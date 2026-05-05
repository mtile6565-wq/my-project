<?php
session_start();
if(!isset($_SESSION['user']))
 header("Location: login.php");
include 'config.php';
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $stmt = $conn->prepare("INSERT INTO sales 
    (drug_name, batch_number, quantity, price, sold_date) VALUES (?,?,?,?,?)");
    $stmt->bind_param('ssids',
        $_POST['drug_name'],
        $_POST['batch_number'],
        $_POST['quantity'],
        $_POST['price'],
        $_POST['sold_date']);
    $stmt->execute();}
?>
<html>
    <head>
     <link rel="stylesheet" href="dicor.css">
</head>
</html>
<div class="container">
         <h2>Drug Sales Registration form</h2>
<form method="POST" class="form-box">
<div class="form-row"><label>Drug name:</label><input type="text" name="drug_name" required></div>
<div class="form-row"><label>Batch no:</label><input type="text" name="batch_number" required></div>
<div class="form-row"><label>Qty:</label><input type="number" name="quantity" required></div>
<div class="form-row"><label>Price:</label><input type="number" step="0.01" name="price" required></div>
<div class="form-row"><label>Date of sales:</label><input type="date" name="sold_date" required></div>
<div class="btn-group">
<a href="dashboard.php" class="btn btn-back">Back</a>
<button class="btn btn-login">➕ Add</button>
<a href="view_all.php" class="btn btn-view">👁️View All</a>
</div>
</form>
</div>