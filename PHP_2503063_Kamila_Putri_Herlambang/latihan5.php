<?php
include "header.php";
?>
<h1>Perulangan while</h1>
<table class="table table-bordered">
    <tr>
        <td>No</td>
        <td>Nama</td>
    </tr>
    <?php
    $nomor = 1;
    while($nomor <= 10) {
      ?>
    <tr>
        <td><?= $nomor?></td>
        <td><?php echo "Nama ".$nomor; ?></td>
    </tr>
    <?php
    $nomor++;
    }
    ?>
</table>
<?php
include "footer.php";
?>