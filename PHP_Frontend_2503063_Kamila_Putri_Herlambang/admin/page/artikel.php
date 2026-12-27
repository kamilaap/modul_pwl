<?php
$db     = new database();
$action = isset($_GET['action']) ? $_GET['action'] : 'default';
switch($action){
    default:
?>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Tanggal</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Admin</th>
            <th>
                <a href="index.php?page=artikel&action=add" class="btn btn-sm btn-primary">
                    <i class="fa fa-plus"></i> Add
                </a>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php
            $nomor = 1;
            $list  = $db->tampil_data("SELECT * FROM artikel a
                        LEFT JOIN kategori b ON a.kode_kategori=b.kode_kategori
                        LEFT JOIN admin c ON a.username=c.username
                        ORDER BY a.tgl_artikel DESC");
            foreach($list as $data){
        ?>
        <tr>
            <td><?=$nomor;?></td>
            <td>
                <img src="../img/<?=$data['gambar_artikel'];?>"
                    alt="<?=$data['jdl_artikel'];?>"
                    style="width:80px; height:60px; object-fit:cover; border-radius:4px;">
            </td>
            <td><?=tgljm_bln($data['tgl_artikel']);?></td>
            <td><?=$data['jdl_artikel'];?></td>
            <td><?=$data['nama_kategori'];?></td>
            <td><?=$data['nama'];?></td>
            <td>
                <a href="index.php?page=artikel&action=edit&id=<?=$data['id_artikel'];?>"
                    class="btn btn-sm btn-warning"><i class="fa fa-pencil"></i></a>
                <a href="index.php?page=artikel&action=hapus&id=<?=$data['id_artikel'];?>"
                    class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
            </td>
        </tr>
        <?php $nomor++; } ?>
    </tbody>
</table>

<?php
    break;
    case 'add':
?>
<h4>Tambah Artikel</h4>
<form method="POST" action="index.php?page=artikel&action=save" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Kategori:</label>
        <select name="kategori" class="form-control" required>
            <option value="">Pilih:</option>
            <?php
                $list_kat = $db->tampil_data("SELECT * FROM kategori ORDER BY urut_kategori ASC");
                foreach($list_kat as $kat){
            ?>
                <option value="<?=$kat['kode_kategori']?>">
                    <?=$kat['nama_kategori']?>
                </option>
            <?php } ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Tanggal:</label>
        <input type="datetime-local" name="tgl" class="form-control" required
            value="<?=date("Y-m-d\TH:i")?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Judul:</label>
        <input type="text" name="judul" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Gambar:</label>
        <input type="file" name="gambar" class="form-control" accept="image/*" required>
        <div id="preview-add" style="margin-top:10px; display:none;">
            <img id="img-preview-add" src=""
                style="max-height:150px; border-radius:6px; border:1px solid #ddd; padding:3px;">
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Isi:</label>
        <textarea name="isi" id="editor" class="form-control" rows="6" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">SIMPAN</button>
    <a href="index.php?page=artikel" class="btn btn-secondary">KEMBALI</a>
</form>

<script>
document.querySelector('input[name="gambar"]').addEventListener('change', function(){
    const file = this.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = function(e){
            document.getElementById('img-preview-add').src = e.target.result;
            document.getElementById('preview-add').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});
</script>

<?php
    break;
    case 'save':
        if(isset($_POST['tgl'])){
            $tgl      = $db->escape($_POST['tgl']);
            $judul    = $db->escape($_POST['judul']);
            $isi      = $_POST['isi'];
            $kategori = $db->escape($_POST['kategori']);

            $gambar_nama = $_FILES['gambar']['name'];
            $gambar_temp = $_FILES['gambar']['tmp_name'];
            $gambar_type = $_FILES['gambar']['type'];

            if($gambar_type != 'image/jpeg'
                && $gambar_type != 'image/pjpeg'
                && $gambar_type != 'image/gif'
                && $gambar_type != 'image/png'){
                echo "<script> alert('".$gambar_type." Gambar tidak dikenali');
                    document.location='index.php?page=artikel&action=add'; </script>";
            } else {
                $query = $db->query_data("INSERT INTO artikel
                            (tgl_artikel, jdl_artikel, isi_artikel, kode_kategori, gambar_artikel, username)
                            VALUES ('$tgl','$judul','$isi','$kategori',
                            '$gambar_nama','".$data_admin['username']."')");
                if($query){
                    move_uploaded_file($gambar_temp, "../img/".$gambar_nama);
                    echo "<script> document.location='index.php?page=artikel'; </script>";
                } else {
                    echo "<script> alert('Gagal menyimpan data');
                        document.location='index.php?page=artikel&action=add'; </script>";
                }
            }
        }
    break;
    case 'edit':
        $id   = $db->escape($_GET['id']);
        $data = $db->get_data("SELECT * FROM artikel a
                    LEFT JOIN kategori b ON a.kode_kategori=b.kode_kategori
                    LEFT JOIN admin c ON a.username=c.username
                    WHERE a.id_artikel='$id'");
?>
<h4>Edit Artikel</h4>
<form method="POST" action="index.php?page=artikel&action=update" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?=$data['id_artikel']?>">
    <input type="hidden" name="gambar_lama" value="<?=$data['gambar_artikel']?>">
    <div class="mb-3">
        <label class="form-label">Kategori:</label>
        <select name="kategori" class="form-control" required>
            <option value="<?=$data['kode_kategori']?>"><?=$data['nama_kategori']?></option>
            <?php
                $list_kat = $db->tampil_data("SELECT * FROM kategori ORDER BY urut_kategori ASC");
                foreach($list_kat as $kat){
                    if($kat['kode_kategori'] != $data['kode_kategori']){
            ?>
                <option value="<?=$kat['kode_kategori']?>">
                    <?=$kat['nama_kategori']?>
                </option>
            <?php } } ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Tanggal:</label>
        <input type="datetime-local" name="tgl" class="form-control" required
            value="<?=date("Y-m-d\TH:i", strtotime($data['tgl_artikel']))?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Judul:</label>
        <input type="text" name="judul" class="form-control" required
            value="<?=$data['jdl_artikel']?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Gambar:</label>
        <img id="img-preview-edit" src="../img/<?=$data['gambar_artikel']?>"
            style="max-height:150px; border-radius:6px; border:1px solid #ddd; padding:3px; display:block; margin-bottom:8px;">
        <input type="file" name="gambar" class="form-control" accept="image/*">
        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
    </div>
    <div class="mb-3">
        <label class="form-label">Isi:</label>
        <textarea name="isi" id="editor" class="form-control" rows="6" required><?=$data['isi_artikel']?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">SIMPAN</button>
    <a href="index.php?page=artikel" class="btn btn-secondary">KEMBALI</a>
</form>

<script>
document.querySelector('input[name="gambar"]').addEventListener('change', function(){
    const file = this.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = function(e){
            document.getElementById('img-preview-edit').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
});
</script>

<?php
    break;
    case 'update':
        if(isset($_POST['id'])){
            $id       = $db->escape($_POST['id']);
            $tgl      = $db->escape($_POST['tgl']);
            $judul    = $db->escape($_POST['judul']);
            $isi      = $_POST['isi'];
            $kategori = $db->escape($_POST['kategori']);

            $gambar_nama = $_FILES['gambar']['name'];
            $gambar_temp = $_FILES['gambar']['tmp_name'];
            $gambar_type = $_FILES['gambar']['type'];

            if($gambar_nama == ""){
                $query = $db->query_data("UPDATE artikel SET
                            tgl_artikel='$tgl',
                            jdl_artikel='$judul',
                            isi_artikel='$isi',
                            kode_kategori='$kategori'
                            WHERE id_artikel='$id'");
                if($query){
                    echo "<script> document.location='index.php?page=artikel'; </script>";
                } else {
                    echo "<script> alert('Gagal update');
                        document.location='index.php?page=artikel&action=edit&id=$id'; </script>";
                }
            } else {
                if($gambar_type != 'image/jpeg'
                    && $gambar_type != 'image/pjpeg'
                    && $gambar_type != 'image/gif'
                    && $gambar_type != 'image/png'){
                    echo "<script> alert('".$gambar_type." Gambar tidak dikenali');
                        document.location='index.php?page=artikel&action=edit&id=$id'; </script>";
                } else {
                    $query = $db->query_data("UPDATE artikel SET
                                tgl_artikel='$tgl',
                                jdl_artikel='$judul',
                                isi_artikel='$isi',
                                kode_kategori='$kategori',
                                gambar_artikel='$gambar_nama'
                                WHERE id_artikel='$id'");
                    if($query){
                        move_uploaded_file($gambar_temp, "../img/".$gambar_nama);
                        if($_POST['gambar_lama'] != "" && file_exists("../img/".$_POST['gambar_lama'])){
                            unlink("../img/".$_POST['gambar_lama']);
                        }
                        echo "<script> document.location='index.php?page=artikel'; </script>";
                    } else {
                        echo "<script> alert('Gagal update');
                            document.location='index.php?page=artikel&action=edit&id=$id'; </script>";
                    }
                }
            }
        }
    break;
    case 'hapus':
        $id          = $db->escape($_GET['id']);
        $cek         = $db->get_data("SELECT gambar_artikel FROM artikel WHERE id_artikel='$id'");
        $file_gambar = "../img/".$cek['gambar_artikel'];
        if(file_exists($file_gambar)){
            unlink($file_gambar);
        }
        $query = $db->query_data("DELETE FROM artikel WHERE id_artikel='$id'");
        if($query){
            echo "<script> document.location='index.php?page=artikel'; </script>";
        } else {
            echo "<script> alert('Gagal menghapus data');
                document.location='index.php?page=artikel'; </script>";
        }
    break;
}
?>

