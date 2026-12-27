<?php include "header.php"; ?>
<h1>Percabangan IF</h1>
<?php
$nama = "Nadia";
$usia = 18;
if ($usia <= 17) {
   $kategori = "Anak-anak";
} else if ($usia <= 30) {
   $kategori = "Dewasa";
} else {
   $kategori = "Tua";
}
?>
<table class="table table-bordered">
    <tr></tr>
        <td>Nama</td>
        <td>Usia</td>
        <td>Kategori</td>
    </tr>
    <tr>
        <td><?= $nama?></td>
        <td><?= $usia?></td>
        <td><?= $kategori?></td>
    </tr>
</table>
<?php include "footer.php"; ?>