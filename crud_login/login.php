<!DOCTYPE html>
<html>

<head>

<title>Pixel Login</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h2>🎀 STUDENT LOGIN 🎀</h2>
<?php
if(isset($_GET['pesan'])){
?>
    <div class="error-box">
        ❌ Username atau Password salah!
    </div>
<?php
}
?>

<form action="proses_login.php" method="POST">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button type="submit">

LOGIN

</button>

</form>

</div>

</body>

</html>