<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


// Sisipkan file konfigurasi atau koneksi ke database
require_once 'config.php'; // Sesuaikan dengan lokasi file config.php

// Lanjutkan dengan kode PHP lainnya setelah session_start()

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['simpan'])) {
    // Ambil data dari form
    $nama_pelanggan = $koneksi->real_escape_string($_POST['namaLengkap']);
    $email_pelanggan = $koneksi->real_escape_string($_POST['email']);
    $jenis_kelamin = $koneksi->real_escape_string($_POST['jenisKelamin']);
    $tanggal_lahir = $koneksi->real_escape_string($_POST['tanggalLahir']);
    $telepon_pelanggan = $koneksi->real_escape_string($_POST['nomorTelepon']);

    // Query untuk menyimpan data ke database
    $query = "INSERT INTO pelanggan (nama_pelanggan, email_pelanggan, jenis_kelamin, tanggal_lahir, telepon_pelanggan) 
              VALUES ('$nama_pelanggan', '$email_pelanggan', '$jenis_kelamin', '$tanggal_lahir', '$telepon_pelanggan')";

    // Eksekusi query
    if ($koneksi->query($query) === TRUE) {
        echo '<script>alert("Data berhasil disimpan"); window.location.href = "biodata.php";</script>';
        exit(); // Hentikan eksekusi skrip setelah pengalihan
    } else {
        echo "Error: " . $query . "<br>" . $koneksi->error;
    }

    // Tutup koneksi database
    $koneksi->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>biodata</title>
    <link rel="stylesheet" href="css/biodata.css">
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- navbar -->
    <?php include 'navbar.php' ?> 


    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="my-account-menu">
                    <h2>My Account</h2>
                    <table class="table">
                        <tbody>
                        <tr id="biodata"><td><a href="biodata.php">Biodata</a></td></tr>
                            <tr id="alamat"><td><a href="alamat.php">Daftar Alamat</a></td></tr>
                            <tr id="pesanan"><td><a href="pesanan.php">Pesanan Saya</a></td></tr>
                            <tr id="wishlist"><td><a href="wishlist.php">Wishlist</a></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-md-8">
                <div class="account-details">
                    <form>
                        <div class="form-group">
                            <label for="namaLengkap">Nama Lengkap</label>
                            <input type="text" class="form-control" id="namaLengkap" placeholder="">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" placeholder="">
                        </div>
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <div>
                                <input type="radio" id="laki-laki" name="jenisKelamin" value="laki-laki">
                                <label for="laki-laki" >Laki-laki</label>
                                <input type="radio" id="perempuan" name="jenisKelamin" value="perempuan">
                                <label for="perempuan">Perempuan</label>
                                <input type="radio" id="rahasia" name="jenisKelamin" value="rahasia">
                                <label for="rahasia">Rahasia</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="tanggalLahir">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggalLahir" placeholder="">
                        </div>
                        <div class="form-group">
                            <label for="nomorTelepon">Nomor Telepon</label>
                            <input type="tel" class="form-control" id="nomorTelepon" placeholder="">
                        </div>
                        <div class="text-right">
                        <a href="" class="btn btn-sm btn-primary">Edit <i class="fas fa-edit"></i></a>
                        <button type="submit" name="simpan" class="btn btn-sm btn-primary">Simpan <i class="fas fa-chevron-right"></i></button>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="js/biodata.js"></script>
</body>
</html>
