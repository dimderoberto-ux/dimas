<?php
function getMenuById($id) {
    global $menuelektronik;
    foreach ($menuelektronik as $menu) {
        if ($menu['id'] == $id) {
            return $menu;
        }
    }
    return null;
}

function formatRupiah($angka) {
    return 'Rp' . number_format($angka,0, ',' , '.');
}
?>