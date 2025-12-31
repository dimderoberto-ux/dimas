<?php
$menuelektronik = array(
    array('id' => 1, 'nama' => 'Laptop', 'harga' => 9000000, 'stock' => 50),
    array('id' => 2, 'nama' => 'Mouse', 'harga' => 150000, 'stock' => 50),
    array('id' => 3, 'nama' => 'Komputer', 'harga' => 9000000, 'stock' => 50),
    array('id' => 4, 'nama' => 'Usb', 'harga' => 90000, 'stock' => 50),
    array('id' => 5, 'nama' => 'Rakit VC', 'harga' => 3000000, 'stock' => 50)
);

function getMenuById($id) {
    global $menuelektronik;
    foreach ($menuelektronik as $menu) {
        if ($menu['id'] == $id) return $menu;
    }
    return null;
}

function formatRupiah($angka) {
    return 'Rp' . number_format($angka, 0, ',', '.');
}