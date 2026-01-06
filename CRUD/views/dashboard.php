<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: index.php");
?>
<link rel="stylesheet" href="assets/css/style.css">

<div class="container">
<h2>مرحبا <?php echo $_SESSION['user']; ?> 👋</h2>
<a href="index.php?page=users">إدارة المستخدمين</a><br>
<a href="logout.php">Logout</a>
</div>
