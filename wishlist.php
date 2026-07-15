<?php
include 'config.php'; // Include your database configuration file

session_start();
if (!isset($_SESSION['id_pelanggan'])) {
    header('Location: login.php'); // Redirect to login page if user is not logged in
    exit();
}

$id_pelanggan = $_SESSION['id_pelanggan'];

// Query to retrieve wishlist items for the current user
$query = "SELECT w.id_wishlist, p.foto_produk, p.nama_produk, p.nama_pengarang, p.harga_produk
          FROM wishlist w
          INNER JOIN products p ON w.id_produk = p.id_produk
          WHERE w.id_pelanggan = $id_pelanggan";

$result = $koneksi->query($query);

// Check if there are wishlist items
if ($result && $result->num_rows > 0) {
    $wishlist_items = $result->fetch_all(MYSQLI_ASSOC); // Fetch all wishlist items
} else {
    $wishlist_items = []; // Initialize as empty array if no wishlist items found
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist</title>
    <link rel="stylesheet" href="css/wishlist.css">
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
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
            <div class="content">
                <h2 class="text-center">Wishlist</h2>
                <div class="wishlist">
                    <?php foreach ($wishlist_items as $item): ?>
                        <div class="book-item">
                            <img src="../assets/img/foto_produk/<?php echo htmlspecialchars($item['foto_produk']); ?>" alt="<?php echo htmlspecialchars($item['nama_produk']); ?>">
                            <div class="book-details">
                                <h3><?php echo htmlspecialchars($item['nama_produk']); ?></h3>
                                <p><?php echo htmlspecialchars($item['nama_pengarang']); ?></p>
                                <p>Rp <?php echo number_format($item['harga_produk'], 0, ',', '.'); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
