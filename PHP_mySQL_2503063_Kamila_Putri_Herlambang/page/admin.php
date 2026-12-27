<?php
switch($_GET['action']){
    default:
?>
<table class="table table-bordered table-striped">
    <thead>
        <th>No</th>
        <th>Username</th>
        <th>Nama</th>
        <th>Riwayat Login</th>
        <th><a href="index.php?page=admin&action=add" class="btn btn-sm btn-primary">
            <span class="glyphicon glyphicon-plus"></span> Add</a></th>
    </thead>
    <tbody>
        <?php
            $nomor=1;
            $query=mysqli_query($koneksi,"SELECT * FROM admin");
            while($data=mysqli_fetch_assoc($query)){
        ?>
        <tr>
            <td><?=$nomor;?></td>
            <td><?=$data['username'];?></td>
            <td><?=$data['nama'];?></td>
            <td><?=$data['riwayatlogin'];?></td>
            <td>
                <a href="index.php?page=admin&action=edit&id=<?=$data['username'];?>"
                    class="btn btn-sm btn-warning"><span class="glyphicon glyphicon-pencil"></span></a>
                <a href="index.php?page=admin&action=resset&id=<?=$data['username'];?>"
                    class="btn btn-sm btn-default"><span class="glyphicon glyphicon-refresh"></span></a>
                <a href="index.php?page=admin&action=hapus&id=<?=$data['username'];?>"
                    class="btn btn-sm btn-danger"><span class="glyphicon glyphicon-trash"></span></a>
            </td>
        </tr>
        <?php
            $nomor++;
            }
        ?>
    </tbody>
</table>
<?php
    break;
    case 'add':
?>
    <form method="POST" action="index.php?page=admin&action=save">
        <label>Username:</label>
        <input type="text" name="user" class="form-control" required="true">
        <label>Password:</label>
        <input type="password" name="pass" class="form-control" required="true">
        <label>Nama Lengkap:</label>
        <input type="text" name="nama" class="form-control" required="true"><br>
        <button type="submit" class="btn btn-primary">SIMPAN</button>
        <a href="index.php?page=admin" class="btn btn-default">KEMBALI</a>
    </form>
<?php
    break;
    case 'save':
        if(isset($_POST['user'])){
            $user = mysqli_real_escape_string($koneksi, $_POST['user']);
            $password = md5($_POST['pass']);
            $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
            $riwayat = date('Y-m-d H:i:s');

            $query = mysqli_query($koneksi, "INSERT INTO admin (username, password, nama, riwayatlogin)
                            VALUES ('$user','$password','$nama','$riwayat')");
            if($query){
                echo "<script> document.location='index.php?page=admin'; </script>";
            } else {
                $error = mysqli_error($koneksi);
                echo "<script> alert('Gagal: $error'); document.location='index.php?page=admin&action=add'; </script>";
            }
        }
    break;
    case 'edit':
        $id = mysqli_real_escape_string($koneksi, $_GET['id']);
        $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$id'");
        $data = mysqli_fetch_assoc($query);
?>
    <form method="POST" action="index.php?page=admin&action=update">
        <input type="hidden" name="id" value="<?=$data['username']?>">
        <label>Username:</label>
        <input type="text" name="user" class="form-control" value="<?=$data['username']?>" disabled="true">
        <label>Nama Lengkap:</label>
        <input type="text" name="nama" class="form-control" required="true" value="<?=$data['nama']?>"><br>
        <button type="submit" class="btn btn-primary">UPDATE</button>
        <a href="index.php?page=admin" class="btn btn-default">KEMBALI</a>
    </form>
<?php
    break;
    case 'update':
        if(isset($_POST['id'])){
            $id = mysqli_real_escape_string($koneksi, $_POST['id']);
            $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
            $query = mysqli_query($koneksi, "UPDATE admin SET nama='$nama' WHERE username='$id'");
            if($query){
                echo "<script> document.location='index.php?page=admin'; </script>";
            } else {
                $error = mysqli_error($koneksi);
                echo "<script> alert('Gagal: $error');
                    document.location='index.php?page=admin&action=edit&id=$id'; </script>";
            }
        }
    break;
    case 'hapus':
        $id = mysqli_real_escape_string($koneksi, $_GET['id']);
        $query = mysqli_query($koneksi, "DELETE FROM admin WHERE username='$id'");
        if($query){
            echo "<script> document.location='index.php?page=admin'; </script>";
        } else {
            echo "<script> alert('Gagal'); document.location='index.php?page=admin'; </script>";
        }
    break;
    case 'resset':
        $id = mysqli_real_escape_string($koneksi, $_GET['id']);
        $password = md5("123456");
        $query = mysqli_query($koneksi, "UPDATE admin SET password='$password' WHERE username='$id'");
        if($query){
            echo "<script> alert('Sukses reset password ke 123456');
                    document.location='index.php?page=admin'; </script>";
        } else {
            echo "<script> alert('Gagal'); document.location='index.php?page=admin'; </script>";
        }
    break;
}
?>