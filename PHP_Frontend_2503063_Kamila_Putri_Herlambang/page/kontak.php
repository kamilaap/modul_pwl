<?php
$db = new database();

if(isset($_POST['kirim'])){
    $nama   = $db->escape($_POST['nama']);
    $email  = $db->escape($_POST['email']);
    $alamat = $db->escape($_POST['alamat']);
    $pesan  = $db->escape($_POST['pesan']);
    $tgl    = date('Y-m-d H:i:s');

    $simpan = $db->query_data("INSERT INTO kontak (nama, email, alamat, pesan, tgl_kontak) 
              VALUES ('$nama', '$email', '$alamat', '$pesan', '$tgl')");

    if($simpan){
        $sukses = "Pesan berhasil dikirim! Terima kasih, $nama 😊";
    } else {
        $gagal = "Gagal mengirim pesan. Silakan coba lagi.";
    }
}
?>

<article class="container" style="margin-top: 30px; margin-bottom: 50px;">
    <div style="
        max-width: 680px;
        margin: 0 auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.08);
        padding: 36px;
    ">
        <h2 style="margin-top:0; font-weight:700; color:#1a1a1a; margin-bottom:4px;">
            Kontak Kami
        </h2>
        <p style="color:#999; margin-bottom:28px; font-size:14px;">
            Punya pertanyaan? Kirim pesan dan kami akan segera merespons.
        </p>

        <?php if(!empty($sukses)): ?>
            <div style="
                background:#e8f5e9; color:#2e7d32;
                padding:14px 18px; border-radius:8px;
                margin-bottom:20px; font-size:14px;
                border-left: 4px solid #2e7d32;">
                ✅ <?=$sukses?>
            </div>
        <?php endif; ?>

        <?php if(!empty($gagal)): ?>
            <div style="
                background:#ffebee; color:#c62828;
                padding:14px 18px; border-radius:8px;
                margin-bottom:20px; font-size:14px;
                border-left: 4px solid #c62828;">
                ❌ <?=$gagal?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div style="margin-bottom:18px;">
                <label style="font-size:13px; font-weight:600; color:#444; display:block; margin-bottom:6px;">
                    Nama Lengkap
                </label>
                <input type="text" name="nama" required
                    style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:8px; font-size:14px; box-sizing:border-box;"
                    placeholder="Masukkan nama lengkap"
                    onfocus="this.style.borderColor='#e65100'; this.style.outline='none'"
                    onblur="this.style.borderColor='#ddd'">
            </div>

            <div style="margin-bottom:18px;">
                <label style="font-size:13px; font-weight:600; color:#444; display:block; margin-bottom:6px;">
                    Email
                </label>
                <input type="email" name="email" required
                    style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:8px; font-size:14px; box-sizing:border-box;"
                    placeholder="kamila@email.com"
                    onfocus="this.style.borderColor='#e65100'; this.style.outline='none'"
                    onblur="this.style.borderColor='#ddd'">
            </div>

            <div style="margin-bottom:18px;">
                <label style="font-size:13px; font-weight:600; color:#444; display:block; margin-bottom:6px;">
                    Alamat
                </label>
                <input type="text" name="alamat" required
                    style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:8px; font-size:14px; box-sizing:border-box;"
                    placeholder="Masukkan alamat"
                    onfocus="this.style.borderColor='#e65100'; this.style.outline='none'"
                    onblur="this.style.borderColor='#ddd'">
            </div>

            <div style="margin-bottom:24px;">
                <label style="font-size:13px; font-weight:600; color:#444; display:block; margin-bottom:6px;">
                    Pesan
                </label>
                <textarea name="pesan" rows="5" required
                    style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:8px; font-size:14px; box-sizing:border-box; resize:vertical;"
                    placeholder="Tulis pesan kamu di sini..."
                    onfocus="this.style.borderColor='#e65100'; this.style.outline='none'"
                    onblur="this.style.borderColor='#ddd'"></textarea>
            </div>

            <button type="submit" name="kirim"
                style="
                    width:100%; padding:12px;
                    background:#e65100; color:#fff;
                    border:none; border-radius:8px;
                    font-size:15px; font-weight:600;
                    cursor:pointer;"
                onmouseover="this.style.background='#bf360c'"
                onmouseout="this.style.background='#e65100'">
                Kirim Pesan →
            </button>
        </form>
    </div>
</article>