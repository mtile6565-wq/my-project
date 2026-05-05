<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: login.php");
include 'config.php';
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $stmt = $conn->prepare("INSERT INTO supplier 
    (supplier_name, drug_name, price, supply_date) VALUES (?,?,?,?)");
    $stmt->bind_param('ssds',
        $_POST['supplier_name'],
        $_POST['drug_name'],
        $_POST['price'],
        $_POST['supply_date']
    );
    $stmt->execute();}
?>
<html>
    <head>
     <link rel="stylesheet" href="dicor.css">
</head>
</html>
<div class="container">
        <p style="align-self: center;"> <h2>Supplier Management form</h2></p> 
<form method="POST" class="form-box">
<div class="form-row"><label>Supplier Name:</label><input type="text" name="supplier_name" required></div>
<div class="form-row"><label>Drug Id:</label><input type="number" name="supply_date" required></div>
<div class="form-row"><label>Drug name:</label><input type="text" name="drug_name" required></div>
<div class="form-row"><label>Price:</label><input type="number" name="price" required></div>
<div class="form-row"><label>Date:</label><input type="date" name="supply_date" required></div>
<div class="btn-group">
<a href="dashboard.php" class="btn btn-back">Back</a>
<button class="btn btn-login">➕Add</button>
<a href="view_supplier.php" class="btn btn-view">🚚View Supplier</a>
</div>
</form>
</div>