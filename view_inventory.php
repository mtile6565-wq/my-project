<?php
include 'header.php';
session_start();
include 'config.php';
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM inventory WHERE id=$id");}
$result = $conn->query("SELECT * FROM inventory ORDER BY id DESC");
?>
<link rel="stylesheet" href="dicor.css">
<div class="top-bar">
</div>
<div class="container">
           <h2>📦Inventory List</h2>
<table class="table-data">
<tr>
<th>ID</th><th>Name</th><th>Batch</th><th>Qty</th><th>Expiry</th><th>Action</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['drug_name'] ?></td>
<td><?= $row['batch_number'] ?></td>
<td><?= $row['quantity'] ?></td>
<td><?= $row['expiry_date'] ?></td>
<td>
<a href="?delete=<?= $row['id'] ?>" class="btn btn-delete">🗑 Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>
         <a href="inventory.php" class="btn btn-back">Back</a>
<?php include 'footer.php'; ?>