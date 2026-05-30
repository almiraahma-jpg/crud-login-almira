<?php

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
    $conn,
    "SELECT * FROM mahasiswa
    WHERE id='$id'"
);

$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $nrp = $_POST['nrp'];

    mysqli_query(
        $conn,
        "UPDATE mahasiswa
        SET
        nama='$nama',
        nrp='$nrp'
        WHERE id='$id'"
    );

    header("location:index.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Student</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h2>🌸 Edit Student Data 🌸</h2>

<form method="POST">

<input
type="text"
name="nama"
value="<?php echo $d['nama']; ?>"
required>

<input
type="text"
name="nrp"
value="<?php echo $d['nrp']; ?>"
required>

<button
type="submit"
name="update">

💖 Update Student

</button>

</form>

<br>

<a href="index.php" class="btn">
⬅ Back Dashboard
</a>

</div>

</body>
</html>