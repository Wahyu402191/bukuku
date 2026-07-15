<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>alamat</title>
    <link rel="stylesheet" href="css/alamat.css">
    <link rel="stylesheet" href="home.css">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" >
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <!-- navbar -->
    <?php include 'navbar.php'?>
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
            <!-- <div class="container"> -->
                <!-- <div class="row"> -->
                    <div class="col-md-8">
                        <h2 class="text-center">Daftar Alamat</h2>
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-end mb-2">
                                    <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-house-add"></i> Tambah Alamat</a>
                                </div>
                                <p class="text-danger font-weight-bold">Rumah</p>
                                <p>elvita</p>
                                <p>Socah, 69116</p>
                                <p>Kab. Bangkalan - Jawa Timur</p>
                                <p>No. Telepon: 08123456789</p>
                                <div>
                                    <a href="#" class="btn btn-primary btn-sm mr-2"><i class="bi bi-pencil"></i> Edit</a>
                                    <a href="#" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Hapus</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    


            
    <script src="js/biodata.js"></script>
</body>
</html>
