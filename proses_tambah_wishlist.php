<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Sisipkan file konfigurasi atau koneksi ke database
require_once 'config.php'; // Sesuaikan dengan lokasi file config.php

// Tangkap data id_produk dari AJAX
if (isset($_POST['id_produk'])) {
    $id_produk = intval($_POST['id_produk']); // Ambil id_produk dan pastikan berupa integer

    // Di sini Anda dapat menyimpan id_produk ke dalam database tabel wishlist
    // Misalnya, simpan ke dalam tabel wishlist dengan id_pelanggan (dari session) dan id_produk

    // Contoh query untuk menyimpan ke dalam tabel wishlist
    $id_pelanggan = $_SESSION['id_pelanggan']; // Sesuaikan dengan session pelanggan yang sesuai
    $query = "INSERT INTO wishlist (id_pelanggan, id_produk) VALUES ($id_pelanggan, $id_produk)";

    if ($koneksi->query($query) === TRUE) {
        echo "Produk berhasil ditambahkan ke wishlist.";
    } else {
        echo "Error: " . $query . "<br>" . $koneksi->error;
    }

    // Tutup koneksi database
    $koneksi->close();
} else {
    echo "ID produk tidak diberikan.";
}
?>
