<?php include 'includes/header.php'; ?>

<?php
$order_id = $_GET['order_id'] ?? 0;

if ($order_id == 0) {
    header('Location: index.php');
    exit();
}

// Fetch order details
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

// Fetch order items
$stmt_items = $conn->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$order_items = $stmt_items->get_result();

?>

<div class="py-5 text-center">
    <h1 class="text-success">Pemesanan Berhasil!</h1>
    <p class="lead">Terima kasih telah memesan dari Earliy.Snack. Pesanan Anda sedang kami proses.</p>
    <hr>
</div>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4>Ringkasan Pesanan</h4>
            </div>
            <div class="card-body">
                <p><strong>Nomor Pesanan:</strong> <?= htmlspecialchars($order['order_number']) ?></p>
                <p><strong>Nama:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
                <p><strong>Alamat:</strong> <?= htmlspecialchars($order['customer_address']) ?></p>
                <p><strong>Telepon:</strong> <?= htmlspecialchars($order['customer_phone']) ?></p>
                <p><strong>Tanggal Pesan:</strong> <?= date('d F Y, H:i', strtotime($order['order_date'])) ?></p>
                <p class="fw-bold"><strong>Total Pembayaran:</strong> Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></p>

                <h5 class="mt-4">Item yang Dipesan:</h5>
                <ul class="list-group mb-3">
                    <?php while($item = $order_items->fetch_assoc()): ?>
                        <li class="list-group-item d-flex justify-content-between lh-sm">
                            <div>
                                <h6 class="my-0"><?= htmlspecialchars($item['name']) ?></h6>
                                <small class="text-muted">Jumlah: <?= $item['quantity'] ?> x Rp <?= number_format($item['price'], 0, ',', '.') ?></small>
                            </div>
                            <span class="text-muted">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                        </li>
                    <?php endwhile; ?>
                </ul>

                <hr>

                <div class="alert alert-info mt-4">
                    <strong>Instruksi Pembayaran:</strong><br>
                    Silakan lakukan pembayaran melalui transfer ke rekening berikut:<br>
                    <strong>BCA: 123-456-7890</strong> a/n Earliy Snack<br>
                    Konfirmasikan pembayaran Anda dengan mengirimkan bukti transfer ke nomor WhatsApp kami di 0812-3456-7890 dengan menyertakan Nomor Pesanan Anda.
                </div>

                <div class="text-center mt-4">
                    <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
