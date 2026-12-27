<h2 class="mb-4" style="color:#ff8906;">Galeri Portfolio Anime</h2>
<p style="color:#ccc;" class="mb-4">Koleksi anime favorit saya.</p>

<?php
$galeri = [
  ['judul' => 'Attack on Titan',  'gambar' => './assets/img/aot.png',      'kategori' => 'Action'],
  ['judul' => 'Demon Slayer',     'gambar' => './assets/img/demon.png',     'kategori' => 'Action'],
  ['judul' => 'Hunter x Hunter',  'gambar' => './assets/img/hxh.png',       'kategori' => 'Adventure'],
  ['judul' => 'One Piece',        'gambar' => './assets/img/onepiece.png',  'kategori' => 'Adventure'],
  ['judul' => 'Naruto',           'gambar' => './assets/img/naruto.png',    'kategori' => 'Action'],
  ['judul' => 'My Hero Academia', 'gambar' => './assets/img/mha.png',       'kategori' => 'Action'],
];
?>

<!-- Grid Galeri -->
<div class="row g-4">
  <?php foreach($galeri as $g): ?>
    <div class="col-md-3">
      <div class="card h-100" style="background:#1a1a2e; border:1px solid #444;">

        <img src="<?= $g['gambar'] ?>"
             class="card-img-top"
             style="height:180px; object-fit:cover;"
             alt="<?= $g['judul'] ?>">

        <div class="card-body text-center">
          <p class="mb-1 fw-bold" style="color:#ffffff;"><?= $g['judul'] ?></p>
          <span class="badge" style="background:#ff8906; color:#000;"><?= $g['kategori'] ?></span>
        </div>

      </div>
    </div>
  <?php endforeach; ?>
</div>