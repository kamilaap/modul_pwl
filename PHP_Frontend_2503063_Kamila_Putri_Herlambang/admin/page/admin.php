<?php
$db = new database();
$action = isset($_GET['action']) ? $_GET['action'] : 'default';
switch($action){
    default:
?>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Nama</th>
            <th>Riwayat Login</th>
            <th>
                <a href="index.php?page=admin&action=add" class="btn btn-sm btn-primary">
                    <i class="fa fa-plus"></i> Add
                </a>
            </th>
        </tr>
    </thead>
    <tbody>
    <?php
        $nomor = 1;
        $list  = $db->tampil_data("SELECT * FROM admin");
        foreach($list as $data){
    ?>
        <tr>
            <td><?=$nomor;?></td>
            <td><?=$data['username'];?></td>
            <td><?=$data['nama'];?></td>
            <td><?=$data['riwayatlogin'];?></td>
            <td>
                <a href="index.php?page=admin&action=edit&id=<?=$data['username'];?>"
                    class="btn btn-sm btn-warning"><i class="fa fa-pencil"></i></a>
                <a href="index.php?page=admin&action=resset&id=<?=$data['username'];?>"
                    class="btn btn-sm btn-secondary"><i class="fa fa-refresh"></i></a>
                <a href="index.php?page=admin&action=hapus&id=<?=$data['username'];?>"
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
    <h4>Tambah Admin</h4>
    <form method="POST" action="index.php?page=admin&action=save">
        <div class="mb-3">
            <label class="form-label">Username:</label>
            <input type="text" name="user" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password:</label>
            <input type="password" name="pass" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Lengkap:</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">SIMPAN</button>
        <a href="index.php?page=admin" class="btn btn-secondary">KEMBALI</a>
    </form>
<?php
    break;
    case 'save':
        if(isset($_POST['user'])){
            $user     = $db->escape($_POST['user']);
            $password = md5($_POST['pass']);
            $nama     = $db->escape($_POST['nama']);
            $riwayat  = date('Y-m-d H:i:s');

            $query = $db->query_data("INSERT INTO admin (username, password, nama, riwayatlogin)
                        VALUES ('$user','$password','$nama','$riwayat')");
            if($query){
                echo "<script> document.location='index.php?page=admin'; </script>";
            } else {
                echo "<script> alert('Gagal'); document.location='index.php?page=admin&action=add'; </script>";
            }
        }
    break;
    case 'edit':
        $id   = $db->escape($_GET['id']);
        $data = $db->get_data("SELECT * FROM admin WHERE username='$id'");
?>
    <h4>Edit Admin</h4>
    <form method="POST" action="index.php?page=admin&action=update">
        <input type="hidden" name="id" value="<?=$data['username']?>">
        <div class="mb-3">
            <label class="form-label">Username:</label>
            <input type="text" class="form-control" value="<?=$data['username']?>" disabled>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Lengkap:</label>
            <input type="text" name="nama" class="form-control" required value="<?=$data['nama']?>">
        </div>
        <button type="submit" class="btn btn-primary">UPDATE</button>
        <a href="index.php?page=admin" class="btn btn-secondary">KEMBALI</a>
    </form>
<?php
    break;
    case 'update':
        if(isset($_POST['id'])){
            $id   = $db->escape($_POST['id']);
            $nama = $db->escape($_POST['nama']);
            $query = $db->query_data("UPDATE admin SET nama='$nama' WHERE username='$id'");
            if($query){
                echo "<script> document.location='index.php?page=admin'; </script>";
            } else {
                echo "<script> alert('Gagal'); document.location='index.php?page=admin&action=edit&id=$id'; </script>";
            }
        }
    break;
    case 'resset':
        $id       = $db->escape($_GET['id']);
        $password = md5("123456");
        $query    = $db->query_data("UPDATE admin SET password='$password' WHERE username='$id'");
        if($query){
            echo "<script> alert('Sukses reset password ke 123456');
                document.location='index.php?page=admin'; </script>";
        } else {
            echo "<script> alert('Gagal'); document.location='index.php?page=admin'; </script>";
        }
    break;
    case 'hapus':
        $id    = $db->escape($_GET['id']);
        $query = $db->query_data("DELETE FROM admin WHERE username='$id'");
        if($query){
            echo "<script> document.location='index.php?page=admin'; </script>";
        } else {
            echo "<script> alert('Gagal'); document.location='index.php?page=admin'; </script>";
        }
    break;
}
?>