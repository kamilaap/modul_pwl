<?php
error_reporting(0);
ini_set('date.timezone', 'Asia/Jakarta');
include "assets/database.php";
include "assets/tgl_indo.php";
include "assets/functionAll.php";

$db = new database();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="<?=base_url()?>/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?=base_url()?>/assets/style.css" rel="stylesheet" />
    <link rel="shortcut icon" href="<?=base_url()?>/img/logopolindra.png" type="image/x-icon" />
    <title>Pemrograman Web POLINDRA</title>
</head>

<body>
    <header>
        <div class="container-fluid">
            <div class="container">
                <h1>PEMROGRAMAN WEB</h1>
            </div>
        </div>
    </header>

    <?php
    include "nav.php";
    switch(url_segment(1)){
        default:
            include "page/home.php";
        break;
        case "artikel":
            include "page/artikel.php";
        break;
        case "read":
            include "page/read.php";
        break;
        case 'kontak':
            include 'page/kontak.php';
        break;
    }
    ?>

    <script src="<?=base_url()?>/assets/jquery.js"></script>
    <script src="<?=base_url()?>/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>