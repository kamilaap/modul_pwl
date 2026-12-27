<?php
include "header.php";
?>
<h1>Perulangan For</h1>
<table class="table table-bordered">
    <tr>
        <td>No</td>
        <td>Nama</td>
    </tr>
    <?php
    for($nomor = 1; $nomor <= 10; $nomor++) {
      ?>
    <tr>
        <td><?= $nomor?></td>
        <td><?php echo "Nama ".$nomor; ?></td>
    </tr>
    <?php
    }
    ?>
</table>
<?php
include "footer.php";
?>