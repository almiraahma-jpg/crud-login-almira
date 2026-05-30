<?php

session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
    exit;
}

include 'koneksi.php';

$total = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) as jumlah FROM mahasiswa"
    )
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Student Management System</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="dashboard">

    <h1>🎀 Student Management System 🎀</h1>

    <p>
        Welcome back,
        <b><?php echo $_SESSION['username']; ?></b> 🌸
    </p>

    <div class="card">

        <h3>👩‍🎓 Total Students</h3>

        <h1>
            <?php echo $total['jumlah']; ?>
        </h1>

    </div>

    <div class="button-group">

        <a href="tambah.php" class="btn">
            ➕ Add Student
        </a>

        <a href="logout.php" class="btn logout">
            🚪 Logout
        </a>

    </div>

    <table class="student-table">

        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NRP</th>
            <th>Aksi</th>
        </tr>

        <?php

        $data = mysqli_query(
            $conn,
            "SELECT * FROM mahasiswa"
        );

        while($d = mysqli_fetch_array($data)){

        ?>

        <tr>

            <td><?php echo $d['id']; ?></td>

            <td><?php echo $d['nama']; ?></td>

            <td><?php echo $d['nrp']; ?></td>

            <td>

                <a href="edit.php?id=<?php echo $d['id']; ?>">
                    🌸 Edit
                </a>

                |

                <a
                href="hapus.php?id=<?php echo $d['id']; ?>"
                onclick="return confirm('Delete this student?')">

                    🗑️ Delete

                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>