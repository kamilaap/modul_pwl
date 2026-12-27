<?php
$db         = new database();
$id         = $db->escape(url_segment(2));
$data       = $db->get_data("SELECT * FROM artikel a 
              INNER JOIN kategori b ON a.kode_kategori=b.kode_kategori 
              WHERE a.id_artikel='".$id."'");
$gambar     = $data['gambar_artikel'];
$src_gambar = (strpos($gambar, 'http') === 0) ? $gambar : base_url() . 'img/' . $gambar;
?>

<article class="container" style="margin-top: 30px; margin-bottom: 50px;">
    <div style="
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.08);
        overflow: hidden;
        max-width: 860px;
        margin: 0 auto;
    ">
        <img src="<?=$src_gambar?>"
            referrerpolicy="no-referrer"
            style="width:100%; height:380px; object-fit:cover; display:block;">

        <div style="padding: 32px;">
            <span style="
                background: #e8f5e9;
                color: #2e7d32;
                font-size: 12px;
                font-weight: 600;
                padding: 4px 12px;
                border-radius: 20px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            ">
                🏷️ <?=$data['nama_kategori']?>
            </span>

            <h2 style="
                margin: 16px 0 8px 0;
                font-size: 28px;
                font-weight: 700;
                color: #1a1a1a;
                line-height: 1.4;
            ">
                <?=$data['jdl_artikel']?>
            </h2>

            <p style="color: #999; font-size: 13px; margin-bottom: 24px; border-bottom: 1px solid #eee; padding-bottom: 16px;">
                📅 <?=tgljm_full($data['tgl_artikel'])?> WIB
                &nbsp;|&nbsp;
                ✍️ <?=$data['username']?>
            </p>

            <div style="
                color: #444;
                font-size: 15px;
                line-height: 1.9;
            ">
                <?=$data['isi_artikel']?>
            </div>

            <div style="margin-top: 32px; padding-top: 20px; border-top: 1px solid #eee;">
                <a href="javascript:history.back()" style="
                    display: inline-block;
                    background: #e65100;
                    color: #fff;
                    padding: 9px 22px;
                    border-radius: 6px;
                    text-decoration: none;
                    font-size: 13px;
                    font-weight: 600;"
                    onmouseover="this.style.background='#bf360c'"
                    onmouseout="this.style.background='#e65100'">
                    ← Kembali
                </a>
            </div>
        </div>
    </div>
</article>