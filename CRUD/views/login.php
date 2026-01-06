<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
<h2>تسجيل الدخول</h2>

<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

<form method="POST" action="index.php?action=login">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button>Login</button>
</form>
</div>

</body>
</html>
