<?php

include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $nrp = $_POST['nrp'];

    mysqli_query(
        $conn,
        "INSERT INTO mahasiswa (nama,nrp)
        VALUES ('$nama','$nrp')"
    );

    header("location:index.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Add Student</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h2>🌸 Add New Student 🌸</h2>

<form method="POST">

<input
type="text"
name="nama"
placeholder="Student Name"
required>

<input
type="text"
name="nrp"
placeholder="Student NRP"
required>

<button
type="submit"
name="simpan">

✨ Save Student

</button>

</form>

<br>

<a href="index.php" class="btn">
⬅ Back Dashboard
</a>

</div>

</body>
</html>