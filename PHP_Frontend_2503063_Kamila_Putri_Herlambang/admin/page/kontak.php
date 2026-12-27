<?php
$db = new database();

if(isset($_GET['hapus'])){
    $id = $db->escape($_GET['hapus']);
    $db->query_data("DELETE FROM kontak WHERE id_kontak='$id'");
    header("Location: " . base_url() . "admin?page=kontak");
    exit;
}

$list  = $db->tampil_data("SELECT * FROM kontak ORDER BY tgl_kontak DESC");
$total = count($list);
?>

<div style="padding: 24px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <div>
            <h4 style="margin:0; font-weight:700; color:#1a1a1a;">Data Kontak Masuk</h4>
            <p style="margin:4px 0 0; color:#999; font-size:13px;">
                Total: <strong><?=$total?></strong> pesan
            </p>
        </div>
    </div>

    <?php if($total == 0): ?>
        <div style="
            text-align:center; padding:60px 20px;
            background:#f9f9f9; border-radius:12px;
            color:#aaa; font-size:15px;">
            Belum ada pesan masuk
        </div>
    <?php else: ?>

        <div style="background:#fff; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,0.07); overflow:hidden;">
            <table style="width:100%; border-collapse:collapse; font-size:14px;">
                <thead>
                    <tr style="background:#f5f5f5; color:#555;">
                        <th style="padding:14px 16px; text-align:left; font-weight:600; width:40px;">#</th>
                        <th style="padding:14px 16px; text-align:left; font-weight:600;">Nama</th>
                        <th style="padding:14px 16px; text-align:left; font-weight:600;">Email</th>
                        <th style="padding:14px 16px; text-align:left; font-weight:600;">Alamat</th>
                        <th style="padding:14px 16px; text-align:left; font-weight:600;">Pesan</th>
                        <th style="padding:14px 16px; text-align:left; font-weight:600;">Tanggal</th>
                        <th style="padding:14px 16px; text-align:center; font-weight:600;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($list as $data): ?>
                        <tr style="border-top:1px solid #f0f0f0;"
                            onmouseover="this.style.background='#fafafa'"
                            onmouseout="this.style.background='#fff'">

                            <td style="padding:14px 16px; color:#bbb;"><?=$no++?></td>

                            <td style="padding:14px 16px;">
                                <strong style="color:#1a1a1a;"><?=$data['nama']?></strong>
                            </td>

                            <td style="padding:14px 16px;">
                                <a href="mailto:<?=$data['email']?>" style="color:#e65100; text-decoration:none;">
                                    <?=$data['email']?>
                                </a>
                            </td>

                            <td style="padding:14px 16px; color:#555;">
                                <?=$data['alamat']?>
                            </td>

                            <td style="padding:14px 16px; color:#555; max-width:220px;">
                                <div style="
                                    background:#f9f9f9; border-left:3px solid #e65100;
                                    padding:8px 10px; border-radius:4px;
                                    font-size:13px; line-height:1.5;">
                                    <?=nl2br(htmlspecialchars($data['pesan']))?>
                                </div>
                            </td>

                            <td style="padding:14px 16px; color:#999; font-size:12px; white-space:nowrap;">
                                <?=date('d M Y', strtotime($data['tgl_kontak']))?>
                                <br>
                                <?=date('H:i', strtotime($data['tgl_kontak']))?> WIB
                            </td>

                            <td style="padding:14px 16px; text-align:center;">
                                <a href="?page=kontak&hapus=<?=$data['id_kontak']?>"
                                    onclick="return confirm('Yakin hapus pesan dari <?=$data['nama']?>?')"
                                    style="
                                        display:inline-block;
                                        background:#ffebee; color:#c62828;
                                        padding:6px 12px; border-radius:6px;
                                        font-size:12px; font-weight:600;
                                        text-decoration:none;"
                                    onmouseover="this.style.background='#c62828'; this.style.color='#fff'"
                                    onmouseout="this.style.background='#ffebee'; this.style.color='#c62828'">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>
</div>