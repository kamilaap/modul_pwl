<?php
error_reporting(0);
ini_set('date.timezone', 'Asia/Jakarta');
include "../assets/database.php";
include "../assets/functionAll.php";
include "../assets/tgl_indo.php";

$db = new database();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Admin - Pemrograman Web</title>
    <link href="<?=base_url()?>bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="<?=base_url()?>assets/ckeditor/ckeditor.js"></script>
</head>
<body>

<nav class="navbar navbar-inverse">
    <div class="container">
        <div class="navbar-header">
            <a class="navbar-brand" href="<?=base_url()?>admin">Admin Panel</a>
        </div>
        <ul class="nav navbar-nav">
            <li><a href="?page=admin">Admin</a></li>
            <li><a href="?page=artikel">Artikel</a></li>
            <li><a href="?page=kategori">Kategori</a></li>
            <li><a href="?page=kontak">Kontak</a></li>
        </ul>
    </div>
</nav>

<div class="container" style="margin-top:20px;">
    <?php
    $page = isset($_GET['page']) ? $_GET['page'] : 'admin';
    switch($page){
        case 'admin':
            include 'page/admin.php';
        break;
        case 'artikel':
            include 'page/artikel.php';
        break;
        case 'kategori':
            include 'page/kategori.php';
        break;
        case 'kontak':
            include 'page/kontak.php';
        break;
        default:
            include 'page/admin.php';
        break;
    }
    ?>
</div>

<script src="<?=base_url()?>assets/jquery.js"></script>
<script src="<?=base_url()?>bootstrap/js/bootstrap.min.js"></script>
<script>
    if(document.getElementById('editor')){
        CKEDITOR.replace('editor');
    }
</script>
</body>
</html>