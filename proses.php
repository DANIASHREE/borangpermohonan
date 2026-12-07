<?php

if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $ic = $_POST['ic'];
    $jantina = $_POST['jantina'];
    $tarikh = $_POST['tarikh'];
    $telefon = $_POST['telefon'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $kelab = $_POST['kelab'];
    $sebab = $_POST['sebab'];

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Proses Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header bg-success text-white text-center">
            <h2>PERMOHONAN BERJAYA!</h2>
        </div>

        <div class="card-body">

            <?php
            if (isset($_POST['submit'])) {
            ?>

            <h4>Maklumat Pemohon</h4>

            <?php
            echo "Nama Penuh: " . htmlspecialchars($nama) . "<br>";
            echo "No Kad Pengenalan: " . htmlspecialchars($ic) . "<br>";
            echo "Jantina: " . htmlspecialchars($jantina) . "<br>";
            echo "Tarikh Lahir: " . htmlspecialchars($tarikh) . "<br>";
            echo "No Telefon: " . htmlspecialchars($telefon) . "<br>";
            echo "Email: " . htmlspecialchars($email) . "<br>";
            echo "Alamat: " . htmlspecialchars($alamat) . "<br>";
            echo "Pilihan Kelab: " . htmlspecialchars($kelab) . "<br>";
            echo "Sebab Memohon: " . htmlspecialchars($sebab) . "<br>";
            ?>

            <?php
            } else {
                echo "Tiada permohonan diterima.";
            }
            ?>

            <br><br>

            <a href="index.php" class="btn btn-primary">
                Kembali
            </a>

        </div>
    </div>

</div>

</body>
</html>