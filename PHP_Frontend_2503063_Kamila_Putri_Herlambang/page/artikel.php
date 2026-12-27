<article class="container" style="margin-top: 30px; margin-bottom: 40px;">
    <?php
    $db   = new database();
    $kode = $db->escape(url_segment(2));
    $list = $db->tampil_data("SELECT * FROM artikel a 
              INNER JOIN kategori b ON a.kode_kategori = b.kode_kategori 
              WHERE a.kode_kategori = '".$kode."'
              ORDER BY a.tgl_artikel DESC");

    if(count($list) == 0){
        echo '<div class="alert alert-info" style="margin-top:20px;">Artikel tidak ditemukan.</div>';
    }

    foreach($list as $data){
        $gambar = $data['gambar_artikel'];
        $src = (strpos($gambar, 'http') === 0)
            ? $gambar
            : base_url() . 'img/' . $gambar;
    ?>
        <div style="
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            overflow: hidden;
            margin-bottom: 28px;
            display: flex;
            flex-direction: row;
        ">
            <div style="flex: 0 0 280px; max-width: 280px;">
                <img src="<?=$src?>"
                    referrerpolicy="no-referrer"
                    style="width:100%; height:100%; min-height:200px; object-fit:cover; display:block;">
            </div>

            <div style="padding: 24px; flex: 1; display:flex; flex-direction:column; justify-content:space-between;">
                <div>
                    <span style="
                        background: #e8f5e9;
                        color: #2e7d32;
                        font-size: 12px;
                        font-weight: 600;
                        padding: 4px 10px;
                        border-radius: 20px;
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                    ">
                        🏷️ <?=$data['nama_kategori']?>
                    </span>
                </div>

                <h3 style="
                    margin: 12px 0 8px 0;
                    font-size: 20px;
                    font-weight: 700;
                    color: #1a1a1a;
                    line-height: 1.4;
                ">
                    <?=$data['jdl_artikel']?>
                </h3>

                <p style="color: #999; font-size: 13px; margin-bottom: 12px;">
                    📅 <?=tgljm_full($data['tgl_artikel'])?> WIB
                </p>

                <p style="
                    color: #555;
                    font-size: 14px;
                    line-height: 1.7;
                    margin-bottom: 16px;
                ">
                    <?=potong_text($data['isi_artikel'], 200)?>...
                </p>

                <div>
                    <a href="<?=base_url().'read/'.$data['id_artikel']?>"
                        style="
                            display: inline-block;
                            background: #e65100;
                            color: #fff;
                            padding: 8px 20px;
                            border-radius: 6px;
                            text-decoration: none;
                            font-size: 13px;
                            font-weight: 600;
                        "
                        onmouseover="this.style.background='#bf360c'"
                        onmouseout="this.style.background='#e65100'">
                        Baca Selengkapnya →
                    </a>
                </div>
            </div>
        </div>
    <?php } ?>
</article>