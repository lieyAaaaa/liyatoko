<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-12 text-center mb-4">
        <h2>Semua Menu Kami</h2>
        <p>Pilih dan nikmati jajanan tradisional favorit Anda.</p>
        <hr class="w-25 mx-auto">
    </div>
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
    <?php
    // Fetch all products from database
    $result = $conn->query("SELECT * FROM products ORDER BY name ASC");

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
    ?>
    <div class="col">
        <div class="card h-100 text-center">
            <img src="<?= $base_url ?>assets/img/<?= htmlspecialchars($row['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['name']) ?>" style="height: 200px; object-fit: cover;">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                <p class="card-text"><?= htmlspecialchars($row['description']) ?></p>
                <p class="card-text fw-bold fs-5">Rp <?= number_format($row['price'], 0, ',', '.') ?></p>
                <div class="mt-auto">
                    <a href="cart_actions.php?action=add&id=<?= $row['id'] ?>" class="btn btn-primary">Tambah ke Keranjang</a>
                </div>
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
