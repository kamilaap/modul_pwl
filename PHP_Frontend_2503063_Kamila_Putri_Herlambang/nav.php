<nav class="navbar navbar-inverse">
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" 
                data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="<?=base_url()?>">Home</a>
        </div>
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav">
                <?php
                $list_nav = $db->tampil_data("SELECT * FROM kategori ORDER BY urut_kategori ASC");
                foreach($list_nav as $data){
                ?>
                    <li>
                        <a href="<?=base_url().'artikel/'.$data['kode_kategori']?>">
                            <?=$data['nama_kategori']?>
                        </a>
                    </li>
                <?php } ?>
                <li><a href="<?=base_url().'kontak'?>">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>