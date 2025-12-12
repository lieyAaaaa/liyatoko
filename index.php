<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <h1>Selamat Datang di Earliy.Snack</h1>
        <p>Menyajikan kelezatan jajanan tradisional langsung ke rumah Anda.</p>
        <a href="menu.php" class="btn btn-primary btn-lg">Lihat Semua Menu</a>
    </div>
</div>

<!-- Produk Unggulan -->
<div class="section-heading">
    <h2>Produk Unggulan Kami</h2>
</div>

<div class="row row-cols-1 row-cols-md-3 row-cols-lg-5 g-4">
    <?php
    // Fetch products from database
    $result = $conn->query("SELECT * FROM products LIMIT 5");

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
    ?>
    <div class="col">
        <div class="card h-100 text-center">
            <img src="<?= $base_url ?>assets/img/<?= htmlspecialchars($row['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['name']) ?>">
            <div class="card-body">
                <h5 class="card-title" style="font-family: var(--font-heading); color: var(--text-dark);"><?= htmlspecialchars($row['name']) ?></h5>
                <p class="card-text" style="font-family: var(--font-body); color: var(--text-light);"><?= number_format($row['price'], 0, ',', '.') ?></p>
                <a href="cart_actions.php?action=add&id=<?= $row['id'] ?>" class="btn btn-primary">Pesan Sekarang</a>
            </div>
        </div>
    </div>
    <?php
        }
    } else {
        echo "<div class='col-12'><p class='text-center'>Produk tidak tersedia saat ini.</p></div>";
    }
    ?>
</div>

<?php include 'includes/footer.php'; ?>
