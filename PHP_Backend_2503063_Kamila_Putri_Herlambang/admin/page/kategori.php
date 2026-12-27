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
            <th>Kode</th>
            <th>Nama Kategori</th>
            <th>Urut</th>
            <th>
                <a href="index.php?page=kategori&action=add" class="btn btn-sm btn-primary">
                    <i class="fa fa-plus"></i> Add
                </a>
            </th>
        </tr>
    </thead>
    <tbody>
    <?php
        $nomor = 1;
        $list  = $db->tampil_data("SELECT * FROM kategori ORDER BY urut_kategori ASC");
        foreach($list as $data){
    ?>
        <tr>
            <td><?=$nomor;?></td>
            <td><?=$data['kode_kategori'];?></td>
            <td><?=$data['nama_kategori'];?></td>
            <td><?=$data['urut_kategori'];?></td>
            <td>
                <a href="index.php?page=kategori&action=edit&id=<?=$data['kode_kategori'];?>"
                    class="btn btn-sm btn-warning"><i class="fa fa-pencil"></i></a>
                <a href="index.php?page=kategori&action=hapus&id=<?=$data['kode_kategori'];?>"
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
    <h4>Tambah Kategori</h4>
    <form method="POST" action="index.php?page=kategori&action=save">
        <div class="mb-3">
            <label class="form-label">Kode Kategori:</label>
            <input type="text" name="kode" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Kategori:</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Urut Kategori:</label>
            <input type="number" name="urut" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">SIMPAN</button>
        <a href="index.php?page=kategori" class="btn btn-secondary">KEMBALI</a>
    </form>
<?php
    break;
    case 'save':
        if(isset($_POST['kode'])){
            $kode = $db->escape($_POST['kode']);
            $nama = $db->escape($_POST['nama']);
            $urut = $db->escape($_POST['urut']);

            $cek = $db->get_data("SELECT * FROM kategori WHERE kode_kategori='$kode'");
            if($cek){
                echo "<script> alert('Kode kategori sudah ada!');
                    document.location='index.php?page=kategori&action=add'; </script>";
            } else {
                $query = $db->query_data("INSERT INTO kategori (kode_kategori, nama_kategori, urut_kategori)
                            VALUES ('$kode','$nama','$urut')");
                if($query){
                    echo "<script> document.location='index.php?page=kategori'; </script>";
                } else {
                    echo "<script> alert('Gagal'); document.location='index.php?page=kategori&action=add'; </script>";
                }
            }
        }
    break;
    case 'edit':
        $id   = $db->escape($_GET['id']);
        $data = $db->get_data("SELECT * FROM kategori WHERE kode_kategori='$id'");
?>
    <h4>Edit Kategori</h4>
    <form method="POST" action="index.php?page=kategori&action=update">
        <input type="hidden" name="id" value="<?=$data['kode_kategori']?>">
        <div class="mb-3">
            <label class="form-label">Kode Kategori:</label>
            <input type="text" class="form-control" value="<?=$data['kode_kategori']?>" disabled>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Kategori:</label>
            <input type="text" name="nama" class="form-control" required value="<?=$data['nama_kategori']?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Urut Kategori:</label>
            <input type="number" name="urut" class="form-control" required value="<?=$data['urut_kategori']?>">
        </div>
        <button type="submit" class="btn btn-primary">UPDATE</button>
        <a href="index.php?page=kategori" class="btn btn-secondary">KEMBALI</a>
    </form>
<?php
    break;
    case 'update':
        if(isset($_POST['id'])){
            $id   = $db->escape($_POST['id']);
            $nama = $db->escape($_POST['nama']);
            $urut = $db->escape($_POST['urut']);
            $query = $db->query_data("UPDATE kategori SET
                        nama_kategori='$nama',
                        urut_kategori='$urut'
                        WHERE kode_kategori='$id'");
            if($query){
                echo "<script> document.location='index.php?page=kategori'; </script>";
            } else {
                echo "<script> alert('Gagal'); document.location='index.php?page=kategori&action=edit&id=$id'; </script>";
            }
        }
    break;
    case 'hapus':
        $id    = $db->escape($_GET['id']);
        $query = $db->query_data("DELETE FROM kategori WHERE kode_kategori='$id'");
        if($query){
            echo "<script> document.location='index.php?page=kategori'; </script>";
        } else {
            echo "<script> alert('Gagal'); document.location='index.php?page=kategori'; </script>";
        }
    break;
}
?>