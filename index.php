<?php
require_once __DIR__ . '/stock.php';
$pageTitle = "Toko Elektronik Dimdee";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h2><?php echo $pageTitle ?></h2>
        <p>Silahkan dipilih sesuai keinginan anda</p>
        <hr>

        <form action="dash.php" method="POST">
            <div class="mb-3">
                <label>Nama Pembeli</label>
                <input type="text" class="form-control" name="nama_pembeli" required>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Pilih</th>
                            <th>Alat Elektronik</th>
                            <th>Harga</th>
                            <th>Stock</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($menuelektronik as $menu): ?>
                        <tr>
                            <td><input type="checkbox" name="menu[]" value="<?php echo $menu['id'];?>"></td>
                            <td><?php echo $menu['nama']; ?></td>
                            <td><?php echo formatRupiah($menu['harga']);?></td>
                            <td><?php echo $menu['stock']; ?></td>
                            <td>
                                <input type="number" class="form-control" name="jumlah[<?php echo $menu['id']; ?>]" value="1" min="1" max="<?php echo $menu['stock'] ?>" style="width: 80px;">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="mb-3">
                <label>Catatan (Opsional)</label>
                <textarea class="form-control" name="catatan" rows="2"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Pesan sekarang</button>
        </form>
    </div>
</body>
</html>