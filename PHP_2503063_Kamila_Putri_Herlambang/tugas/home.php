<?php
$artikel = [
  [
    'id' => 1,
    'judul' => 'Attack on Titan',
    'genre' => 'Action, Dark Fantasy',
    'rating' => 9.8,
    'gambar' => './assets/img/aot.png',
    'deskripsi' => 'Kisah manusia yang berjuang melawan para Titan raksasa di balik tembok besar. Cerita epik dengan plot twist yang mengejutkan!',
    'isi' => 'Attack on Titan adalah anime legendaris karya Hajime Isayama. Berlatar di dunia di mana manusia hidup di dalam tembok raksasa untuk berlindung dari Titan. Saat tembok jebol, Eren Yeager bersumpah membasmi semua Titan. Anime ini terkenal dengan alur cerita yang kompleks, karakter yang kuat, dan ending yang kontroversial namun berkesan.'
  ],
  [
    'id' => 3,
    'judul' => 'Demon Slayer',
    'genre' => 'Action, Supernatural',
    'rating' => 9.5,
    'gambar' => './assets/img/demon.png',
    'deskripsi' => 'Tanjiro berjuang menjadi pembasmi iblis untuk menyembuhkan adiknya Nezuko yang berubah menjadi iblis.',
    'isi' => 'Kimetsu no Yaiba atau Demon Slayer menceritakan Tanjiro Kamado yang keluarganya dibantai iblis. Adiknya Nezuko selamat namun berubah menjadi iblis. Tanjiro kemudian bergabung dengan Demon Slayer Corps untuk mencari cara menyembuhkan adiknya. Anime ini terkenal dengan animasinya yang memukau dan pertarungan yang spektakuler.'
  ],
  [
    'id' => 4,
    'judul' => 'Hunter x Hunter',
    'genre' => 'Adventure, Fantasy',
    'rating' => 9.4,
    'gambar' => './assets/img/hxh.png',
    'deskripsi' => 'Gon Freecss mencari ayahnya yang merupakan Hunter legendaris dengan berteman bersama Killua, Kurapika, dan Leorio.',
    'isi' => 'Hunter x Hunter mengikuti perjalanan Gon Freecss yang ingin menjadi Hunter untuk menemukan ayahnya, Ging Freecss. Di perjalanannya ia bertemu Killua Zoldyck dari keluarga pembunuh, Kurapika yang membalas dendam, dan Leorio yang ingin jadi dokter. Sistem kekuatan Nen dalam anime ini sangat unik dan kompleks.'
  ],
  [
    'id' => 5,
    'judul' => 'One Piece',
    'genre' => 'Adventure, Comedy',
    'rating' => 9.3,
    'gambar' => './assets/img/onepiece.png',
    'deskripsi' => 'Monkey D. Luffy dan krunya berlayar mengarungi Grand Line untuk menemukan harta karun One Piece dan menjadi Raja Bajak Laut.',
    'isi' => 'One Piece adalah anime terpanjang dan tersukses karya Eiichiro Oda. Luffy yang memiliki kemampuan tubuh karet bercita-cita menjadi Raja Bajak Laut. Ia mengumpulkan nakama terbaik dan menghadapi berbagai tantangan di lautan. Dunia One Piece sangat luas dengan lore yang mendalam dan karakter yang tak terlupakan.'
  ],
];
?>
<h2 class="mb-3" style="color:#ff8906;">Anime Terpopuler</h2>
<div id="animeCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <?php foreach($artikel as $i => $a): ?>
      <button type="button" data-bs-target="#animeCarousel" data-bs-slide-to="<?= $i ?>" 
        <?= $i==0 ? 'class="active"' : '' ?>></button>
    <?php endforeach; ?>
  </div>
  <div class="carousel-inner rounded">
    <?php foreach($artikel as $i => $a): ?>
      <div class="carousel-item <?= $i==0 ? 'active' : '' ?>">
        <a href="index.php?halaman=home&artikel=<?= $a['id'] ?>">
          <img src="<?= $a['gambar'] ?>" class="d-block w-100" style="height:320px; object-fit:cover;" alt="<?= $a['judul'] ?>">
          <div class="carousel-caption d-none d-md-block" style="background:rgba(0,0,0,0.6); border-radius:8px; padding:10px;">
            <h5 style="font-family:'Bangers',cursive; font-size:1.8rem; color:#ff8906;"><?= $a['judul'] ?></h5>
            <p><?= $a['genre'] ?> &nbsp;⭐ <?= $a['rating'] ?>/10</p>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#animeCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#animeCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>
<?php
if (isset($_GET['artikel'])):
  $id = (int)$_GET['artikel'];
  $detail = null;
  foreach($artikel as $a) {
    if ($a['id'] == $id) $detail = $a;
  }
  if ($detail):
?>
<!-- DETAIL ARTIKEL -->
<div class="mb-5 p-4" style="background:#1a1a2e; border:2px solid #ff8906; border-radius:12px;">
  <a href="index.php?halaman=home" class="btn btn-sm btn-orange mb-3">← Kembali</a>
  <img src="<?= $detail['gambar'] ?>" class="img-fluid rounded mb-3 w-100" style="max-height:300px; object-fit:cover;" alt="<?= $detail['judul'] ?>">
  <h2 style="color:#ff8906;"><?= $detail['judul'] ?></h2>
  <p><span class="badge" style="background:#ff8906; color:#000;"><?= $detail['genre'] ?></span>
     &nbsp;⭐ <strong><?= $detail['rating'] ?>/10</strong></p>
  <p><?= $detail['isi'] ?></p>

  <hr style="border-color:#333;">
  <h4 style="color:#ff8906;">Tulis Komentar</h4>
  <form method="POST" action="index.php?halaman=home&artikel=<?= $detail['id'] ?>">
    <div class="mb-2">
      <input type="text" name="nama_komen" class="form-control" placeholder="Nama kamu" style="background:#0f0e17; color:#fff; border-color:#333;" required>
    </div>
    <div class="mb-2">
      <textarea name="isi_komen" class="form-control" rows="3" placeholder="Tulis komentar..." style="background:#0f0e17; color:#fff; border-color:#333;" required></textarea>
    </div>
    <button type="submit" class="btn btn-orange">Kirim Komentar</button>
  </form>

  <?php if (!empty($_POST['nama_komen'])): ?>
    <div class="mt-3 p-3" style="background:#0f0e17; border-left:4px solid #ff8906; border-radius:6px;">
      <strong style="color:#ff8906;"><?= htmlspecialchars($_POST['nama_komen']) ?></strong>
      <p class="mb-0"><?= htmlspecialchars($_POST['isi_komen']) ?></p>
    </div>
  <?php endif; ?>
</div>
<?php endif; endif; ?>
<!-- KATALOG ARTIKEL -->
<h2 class="mb-3" style="color:#ff8906;">Semua Anime</h2>
<div class="row g-4">
  <?php foreach($artikel as $a): ?>
    <div class="col-md-4">
      <a href="index.php?halaman=home&artikel=<?= $a['id'] ?>" style="text-decoration:none;">
        <div class="card h-100">
          <img src="<?= $a['gambar'] ?>" class="card-img-top" style="height:180px; object-fit:cover;" alt="<?= $a['judul'] ?>">
          <div class="card-body">
            <h5 class="card-title" style="color:#ff8906; font-family:'Bangers',cursive; font-size:1.4rem;"><?= $a['judul'] ?></h5>
            <p class="card-text text-muted small"><?= $a['genre'] ?></p>
            <p class="card-text">⭐ <strong><?= $a['rating'] ?>/10</strong></p>
            <p class="card-text small"><?= substr($a['deskripsi'], 0, 80) ?>...</p>
            <span class="btn btn-orange btn-sm">Baca Selengkapnya →</span>
          </div>
        </div>
      </a>
    </div>
  <?php endforeach; ?>
</div>
