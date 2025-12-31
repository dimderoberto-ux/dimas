<?php
require_once __DIR__ . '/stock.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nama_pembeli = isset($_POST['nama_pembeli']) ? trim($_POST['nama_pembeli']) : '';
$menu_ids = isset($_POST['menu']) ? $_POST['menu'] : array();
$jumlah_input = isset($_POST['jumlah']) ? $_POST['jumlah'] : array();
$catatan = isset($_POST['catatan']) ? trim($_POST['catatan']) : '';

if (empty($nama_pembeli)) die('Nama pembeli harus di isi!');
if (empty($menu_ids)) die('Pilih minimal 1 menu!');

$pesanan = array();
$total = 0;

foreach ($menu_ids as $menu_id) {
    $menu = getMenuById($menu_id);
    if ($menu) {
        $qty = isset($jumlah_input[$menu_id]) ? (int)$jumlah_input[$menu_id] : 1;
        
        // Validasi stok
        if ($qty < 1) $qty = 1;
        if ($qty > $menu['stock']) $qty = $menu['stock'];

        $subtotal = $menu['harga'] * $qty;
        $total += $subtotal; 

        $pesanan[] = array(
            'nama' => $menu['nama'], 
            'harga' => $menu['harga'], 
            'jumlah' => $qty, 
            'subtotal' => $subtotal
        );
    }
}

$nomor_invoice = 'INV-' . date('Ymd') . '-' . rand(1000, 9999);
$tanggal = date('d/m/Y H:i:s');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - Toko Elektronik Dimdee</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h2>Invoice Barang</h2>
        <p>Toko Elektronik Dimdee</p>
        <hr>
        <p><strong>No. Invoice  : </strong><?php echo $nomor_invoice; ?></p>
        <p><strong>Tanggal      : </strong><?php echo $tanggal; ?></p>
        <p><strong>Nama Pembeli : </strong><?php echo htmlspecialchars($nama_pembeli); ?></p>

        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Barang</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($pesanan as $item) : ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $item['nama']; ?></td>
                    <td><?php echo formatRupiah($item['harga']); ?></td>
                    <td><?php echo $item['jumlah']; ?></td>
                    <td><?php echo formatRupiah($item['subtotal']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4"><strong>Total</strong></td>
                    <td><strong><?php echo formatRupiah($total); ?></strong></td>
                </tr>
            </tfoot>
        </table>

        <?php if (!empty($catatan)): ?>
            <p><strong>Catatan : </strong> <?php echo htmlspecialchars($catatan); ?> </p>
        <?php endif; ?>

        <a href="index.php" class="btn btn-primary">Pesan Lagi</a>
        <button onclick="window.print()" class="btn btn-secondary">Cetak</button>
    </div>
</body>
</html>