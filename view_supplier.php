<?php
session_start();
include 'config.php';

if(isset($_GET['delete'])){
    $conn->query("DELETE FROM supplier WHERE id=".$_GET['delete']);
}

$result = $conn->query("SELECT * FROM supplier");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="dicor.css">
    <title>Supplier List</title>
</head>

<body>

<div class="container">
    <h3>Supplier List with Supplied Drug</h3>

    <table class="table-data">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Drug</th>
            <th>Price</th>
            <th>Action</th>
        </tr>

        <?php while($r=$result->fetch_assoc()): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= $r['supplier_name'] ?></td>
            <td><?= $r['drug_name'] ?></td>
            <td><?= $r['price'] ?></td>
            <td>
                <a href="?delete=<?= $r['id'] ?>" class="btn-delete">🗑delte</a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>

    <a href="supplier.php" class="btn-back">Back</a>

</div>

</body>
</html>