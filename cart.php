<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-12 text-center mb-4">
        <h2>Keranjang Belanja Anda</h2>
        <hr class="w-25 mx-auto">
    </div>
</div>

<?php
$cart_items = $_SESSION['cart'] ?? [];
if (empty($cart_items)): ?>
    <div class="alert alert-info text-center" role="alert">
        Keranjang belanja Anda kosong. Yuk, mulai belanja!
    </div>
    <div class="text-center">
        <a href="menu.php" class="btn btn-primary">Lihat Menu</a>
    </div>
<?php else: ?>
    <form action="cart_actions.php?action=update" method="post">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col" colspan="2">Produk</th>
                        <th scope="col">Harga</th>
                        <th scope="col" class="text-center">Jumlah</th>
                        <th scope="col" class="text-end">Subtotal</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    foreach ($cart_items as $id => $item):
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td style="width: 100px;"><img src="assets/img/<?= htmlspecialchars($item['image']) ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($item['name']) ?>"></td>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                        <td class="text-center" style="width: 120px;">
                            <input type="number" name="quantities[<?= $id ?>]" class="form-control text-center" value="<?= $item['quantity'] ?>" min="1">
                        </td>
                        <td class="text-end">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                        <td class="text-end">
                            <a href="cart_actions.php?action=remove&id=<?= $id ?>" class="btn btn-danger btn-sm">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-end fw-bold">Total</td>
                        <td class="text-end fw-bold">Rp <?= number_format($total, 0, ',', '.') ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="d-flex justify-content-between">
            <a href="cart_actions.php?action=clear" class="btn btn-danger">Kosongkan Keranjang</a>
            <button type="submit" class="btn btn-primary">Perbarui Jumlah</button>
        </div>
    </form>

    <hr class="my-4">

    <div class="row mt-4">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header text-center">
                    <h4>Data Pelanggan</h4>
                </div>
                <div class="card-body">
                    <form action="order_process.php" method="post">
                        <div class="mb-3">
                            <label for="customer_name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="customer_address" class="form-label">Alamat Lengkap</label>
                            <textarea class="form-control" id="customer_address" name="customer_address" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="customer_phone" class="form-label">Nomor Telepon (WhatsApp)</label>
                            <input type="tel" class="form-control" id="customer_phone" name="customer_phone" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">Proses Pemesanan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
