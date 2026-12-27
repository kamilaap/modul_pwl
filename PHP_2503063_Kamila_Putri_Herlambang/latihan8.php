<?php
include "header.php";
?>
<h1>Manipulasi String</h1>
<?php
$nama = "Adeeva Nadia";
// memisahkan variabel $nama berdasarkan spasi
$pecah = explode(" ", $nama);
echo "Nama Original : ".$nama."<br>";
// mengubah ke huruf kapital
echo "Nama Kapital : ".strtoupper($nama)."<br>";
// mengubah ke huruf kecil
echo "Nama Kecil : ".strtolower($nama)."<br>";
// menampilkan array ke-0 variabel $pecah
echo "Nama Depan : ".$pecah[0]."<br>";
// menampilkan array ke-1 variabel $pecah
echo "Nama Belakang : ".$pecah[1]."<br>";
?>
<?php
include "footer.php";
?>