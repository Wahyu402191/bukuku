
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <link rel="stylesheet" href="css/checkout.css">
    <link rel="stylesheet" href="home.css">

</head>
<body>
    
<!-- Navbar -->
<?php include 'navbar.php'; ?>

    <div class="container">
        <div class="column">
            <div class="section address-section">
                <h2>Alamat Tujuan Pengiriman</h2>
                <p>elvita | 08123456789</p>
                <p>Jl. mertajasah No. 79, Socah, Kab. Bangkalan, Jawa Timur, 69191</p>
            </div>
            <div class="section order-section">
                <h2>Pesanan 1</h2>
                <div class="order-item">
                    <img src="https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//catalog-image/102/MTA-96381282/oem_oem_full01.jpg" alt="Laut Bercerita">
                    <div class="order-details">
                        <p>Laut Bercerita</p>
                        <p>Soft cover - 1 barang</p>
                        <p>Rp. 95,000</p>
                    </div>
                </div>
                <div class="shipping-method">
                    <h2>Metode Pengiriman</h2>
                    <input type="radio" id="jne" name="shipping" value="70000">
                    <label for="jne">JNE (Rp. 70,000)</label><br>
                    <input type="radio" id="jnt" name="shipping" value="75000">
                    <label for="jnt">JNT (Rp. 75,000)</label><br>
                </div>
            </div>
        </div>
        <div class="column">
            <div class="section payment-method-section">
                <h2>Metode Pembayaran</h2>
                <div class="container mt-5">
                    <!-- Button to Open the Modal -->
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#paymentModal">
                        Pilih Metode Pembayaran
                    </button>
            
                    <?php 'pembayaran.php' ; ?>
                </div>
                    
                </div>
        
            <div class="section summary-section">
                <h2>Rincian Belanja</h2>
                <label for="voucher">Voucher</label>
                <input type="text" id="voucher" value="apimenyala"><br>
                <button onclick="applyVoucher()">Lihat Voucher</button>
                <div class="summary-details">
                    <p>Total Harga: Rp. 95,000</p>
                    <p>Total Biaya Pengiriman: Rp. <span id="shipping-cost">0</span></p>
                    <p>Total Pembayaran: Rp. <span id="total-payment">95,000</span></p>
                </div>
                <button onclick="processPayment()">BAYAR</button>
            </div>
        </div>
    </div>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>