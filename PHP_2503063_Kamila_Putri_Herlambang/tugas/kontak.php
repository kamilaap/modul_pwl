<?php error_reporting(0); ?>

<h2 class="mb-4" style="color:#ff8906;">Kontak Kami</h2>

<div class="row">
  <div class="col-md-6">
    <div class="p-4" style="background:#1a1a2e; border:1px solid #333; border-radius:12px;">
      <h4 class="mb-3" style="color:#ff8906;">Form Kontak</h4>

      <form method="POST" action="index.php?halaman=kontak">
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="nama" class="form-control" placeholder="Nama kamu..." 
                 style="background:#0f0e17; color:#fff; border-color:#444;" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" placeholder="email@contoh.com" 
                 style="background:#0f0e17; color:#fff; border-color:#444;" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Subjek</label>
          <input type="text" name="subjek" class="form-control" placeholder="Subjek pesan..." 
                 style="background:#0f0e17; color:#fff; border-color:#444;" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Pesan</label>
          <textarea name="pesan" class="form-control" rows="5" placeholder="Tulis pesanmu di sini..." 
                    style="background:#0f0e17; color:#fff; border-color:#444;" required></textarea>
        </div>
        <button type="submit" class="btn btn-orange w-100">Kirim Pesan 🚀</button>
      </form>
    </div>
  </div>

  <div class="col-md-6">
    <!-- Tampilkan hasil POST -->
    <?php if (!empty($_POST['nama'])): ?>
      <div class="p-4 mb-4" style="background:#1a1a2e; border:2px solid #ff8906; border-radius:12px;">
        <h5 style="color:#ff8906;">Pesan Terkirim!</h5>
        <p>Terima kasih, pesan kamu sudah kami terima. Berikut detailnya:</p>
        <table class="table table-borderless" style="color:#fff;">
          <tr>
            <td width="30%"><strong>Nama</strong></td>
            <td><?= htmlspecialchars($_POST['nama']) ?></td>
          </tr>
          <tr>
            <td><strong>Email</strong></td>
            <td><?= htmlspecialchars($_POST['email']) ?></td>
          </tr>
          <tr>
            <td><strong>Subjek</strong></td>
            <td><?= htmlspecialchars($_POST['subjek']) ?></td>
          </tr>
          <tr>
            <td><strong>Pesan</strong></td>
            <td><?= htmlspecialchars($_POST['pesan']) ?></td>
          </tr>
        </table>
      </div>
    <?php endif; ?>

    <!-- Info kontak -->
    <div class="p-4" style="background:#1a1a2e; border:1px solid #333; border-radius:12px;">
      <h4 class="mb-3" style="color:#ff8906;">📍 Info Kontak</h4>
      <p>🏫 <strong>Kampus:</strong> Politeknik Negeri Indramayu</p>
      <p>📧 <strong>Email:</strong> kp.herlambang@gmail.com</p>
      <p>📱 <strong>Instagram:</strong>kamilaputrih</p>
      <hr style="border-color:#333;">
      <p class="small" style="color:#aaa;">
        💡 Punya rekomendasi anime? Atau ada bug di website ini? Jangan ragu untuk menghubungi saya!
      </p>
    </div>
  </div>
</div>
