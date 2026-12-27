<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>AniRating - Review Anime</title>
  <link href="./assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bangers&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="./assets/style.css" rel="stylesheet">
</head>
<body>
<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">AnimeRating</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link <?= (!isset($_GET['halaman']) || $_GET['halaman']=='home') ? 'active' : '' ?>" href="index.php?halaman=home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= (isset($_GET['halaman']) && $_GET['halaman']=='profil') ? 'active' : '' ?>" href="index.php?halaman=profil">Profil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= (isset($_GET['halaman']) && $_GET['halaman']=='galeri') ? 'active' : '' ?>" href="index.php?halaman=galeri">Galeri</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= (isset($_GET['halaman']) && $_GET['halaman']=='kontak') ? 'active' : '' ?>" href="index.php?halaman=kontak">Kontak</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4">
