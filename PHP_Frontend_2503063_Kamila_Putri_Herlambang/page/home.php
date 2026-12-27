<?php
$db       = new database();
$carousel = $db->tampil_data("SELECT * FROM artikel ORDER BY tgl_artikel DESC LIMIT 0,4");
?>

<div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
        <?php $num = 0; foreach($carousel as $data): ?>
            <li data-target="#carousel-example-generic" 
                data-slide-to="<?=$num?>" 
                class="<?=($num == 0) ? 'active' : ''?>"></li>
        <?php $num++; endforeach; ?>
    </ol>

    <div class="carousel-inner" role="listbox">
        <?php $num = 0; foreach($carousel as $data):
            $gambar = $data['gambar_artikel'];
            $src = (strpos($gambar, 'http') === 0) 
                ? $gambar 
                : base_url() . 'img/' . $gambar;
        ?>
            <div class="item <?=($num == 0) ? 'active' : ''?>">
                <a href="<?=base_url().'read/'.$data['id_artikel']?>">
                    <img src="<?=$src?>"
                        referrerpolicy="no-referrer"
                        style="width:100%; height:280px; object-fit:cover;">
                </a>
                <div class="carousel-caption" style="background:rgba(0,0,0,0.45); padding:16px; border-radius:8px;">
                    <h2 style="margin:0 0 8px 0;">
                        <a href="<?=base_url().'read/'.$data['id_artikel']?>" style="color:#fff; text-decoration:none;">
                            <?=$data['jdl_artikel']?>
                        </a>
                    </h2>
                    <p style="margin:0;"><?=potong_text($data['isi_artikel'], 150)?>...</p>
                </div>
            </div>
        <?php $num++; endforeach; ?>
    </div>

    <a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">
        <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
    </a>
    <a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">
        <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
    </a>
</div>