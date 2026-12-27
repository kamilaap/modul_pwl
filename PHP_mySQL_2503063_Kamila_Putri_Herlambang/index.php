<?php
error_reporting(0);
include "assets/koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <title>CRUD</title>
  </head>
  <body>
    <div class="container">
        <h2>CRUD PHP MySQL</h2>
      <div class="row">
            <div class="col-sm-3">
              <div class="list-group">
                    <a class="list-group-item" href="index.php?page=admin">Admin</a>
                    <a class="list-group-item" href="index.php?page=kategori">Kategori</a>
                    <a class="list-group-item" href="index.php?page=artikel">Artikel</a>
              </div>
            </div>
            <div class="col-sm-9">
              <?php
                    switch($_GET['page']){
                        default:
                            include "page/admin.php";
                        break;
                        case 'kategori':
                            include "page/kategori.php";
                        break;
                        case 'artikel':
                            include "page/artikel.php";
                        break;
                    }
              ?>
            </div>
      </div>
    </div>
    <script src="assets/jquery.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
  </body>
</html>