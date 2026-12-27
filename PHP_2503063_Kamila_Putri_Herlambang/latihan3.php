<?php include "header.php"; ?>
<h1>Percabangan Switch</h1>
<?php
$nama = "Nadia";
$menu = 1;
switch ($menu) {
     default:
        $makanan = "Ayam Goreng";
        break;
    case 1:
        $makanan = "Ayam Bakar";
        break;
    case 2:
        $makanan = "Ikan Bakar";
        break;
}
?>
<table class="table table-bordered">
    <tr></tr>
        <td>Nama</td>
        <td>Menu</td>
        <td>Makanan</td>
    </tr>
    <tr>
        <td><?= $nama?></td>
        <td><?= $menu?></td>
        <td><?= $makanan?></td>
    </tr>