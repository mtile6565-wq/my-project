<?php
$host = "localhost";
$db   = "pharmacy_db";
$user = "root";
$pass = "";  
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('<h2 style="color:red; text-align:left; margin-top:50px;">
         ❌ Database Connection FAILED<br>
         <small>'.$conn->connect_error.'</small>
         </h2>');
}
if (basename($_SERVER['PHP_SELF']) === 'config.php') {
    echo '<h2 style="color:#43a047; text-align:left;margin-left:90px; margin-top:70px;">
          ✅ Database Connected Successfully!<br>
          <span style="font-size:4em;">🔗</span>
          </h2>';
    exit;
}
?>