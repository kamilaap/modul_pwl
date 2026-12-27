<?php
$halaman = isset($_GET['halaman']) ? $_GET['halaman'] : 'home';
include "header.php";
if ($halaman == 'home' || $halaman == '') {
    include "home.php";
} elseif ($halaman == 'profil') {
    include "profil.php";
} elseif ($halaman == 'galeri') {
    include "galeri.php";
} elseif ($halaman == 'kontak') {
    include "kontak.php";
} else {
    echo "<div class='text-center py-5'>
            <h2 style='color:#ff8906;'>404 - Halaman Tidak Ditemukan</h2>
            <p>Halaman yang kamu cari tidak ada.</p>
            <a href='index.php' class='btn btn-orange'>Kembali ke Home</a>
          </div>";
}
include "footer.php";
?>
