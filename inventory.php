<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: login.php");
include 'config.php';

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $stmt = $conn->prepare("INSERT INTO inventory (drug_name, batch_number, quantity, expiry_date, storage_location) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('ssiss',
        $_POST['drug_name'],
        $_POST['batch_number'],
        $_POST['quantity'],
        $_POST['expiry_date'],
        $_POST['storage_location']
    );
    if ($stmt->execute()) $success = "Saved!";
    else $error = "Error!";
}
?>
<link rel="stylesheet" href="dicor.css">
<div class="top-bar">
</div>
<div class="container">
              <h2> Drug Inventory form</h2>
<?php if($success) echo "<p style='color:green'>$success</p>"; ?>
<form method="POST" class="form-box">
<div class="form-row"><label>Drug Name:</label><input type="text" name="drug_name" required></div>
<div class="form-row"><label>Batch number:</label><input type="text" name="batch_number" required></div>
<div class="form-row"><label>Quantity:</label><input type="number" name="quantity" required></div>
<div class="form-row"><label>Expiry date:</label><input type="date" name="expiry_date" required></div>
<div class="form-row"><label>drug Location:</label><input type="text" name="storage_location" required></div>
<div class="btn-group">
     <a href="dashboard.php" class="btn btn-login">Back</a>
<button class="btn btn-login">➕Add</button>
 <a href="view_inventory.php" class="btn btn-login">👁️View Drugs</a>
</div>
</form>
</div>
<?php
include 'footer.php';
?>