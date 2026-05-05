<?php
include 'header.php';
include 'navbar.php';          
session_start();
if(!isset($_SESSION['user'])) header("Location: login.php");
?>
<link rel="stylesheet" href="dicor.css">

<div class="container">
    <h3>This is Pharmacy Management System Dashboard <br>
         Select Modules on there navigation to acces <br>any  thing in the system. 
         <br>👤📦 inventory  <br>👤🚚view all   <br>👤💰  sales<br>👤🧾 report <br>👤⏰ expiry <br>👤📊 supplier
</h3>
   
</div>
<?php include 'footer.php'; ?>