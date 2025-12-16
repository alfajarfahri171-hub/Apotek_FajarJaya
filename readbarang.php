<?php
require_once('koneksi.php');
include('layout/navbar.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Apotek Bersama</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>

<div class="container">
    <div class="row">
        <div class="col-lg-12">

            <table class="table table-hover table-bordered" style="margin-top:10px">
                <tr class="success">
                    <th width="50px">No</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Harga Barang</th>
                    <th>Tanggal Masuk</th>
                    <th style="text-align:center">Actions</th>
                </tr>

                <?php
                $sql = "SELECT * FROM barangmasuk";
                $row = $koneksi->prepare($sql);
                $row->execute();
                $hasil = $row->fetchAll();

                $no = 1;
                foreach ($hasil as $isi) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $isi['namabarang']; ?></td>
                    <td><?= $isi['stok']; ?></td>
                    <td><?= $isi['harga']; ?></td>
                    <td><?= $isi['tanggal']; ?></td>
                    <td style="text-align:center">
                        <a href="edit.php?id=<?= $isi['id_barang']; ?>" class="btn btn-success btn-md">
                            <span class="fa fa-edit"></span>
                        </a>
                        <a onclick="return confirm('Apakah yakin data akan di hapus?')" 
                           href="hapus.php?id=<?= $isi['id_barang']; ?>" 
                           class="btn btn-danger btn-md">
                            <span class="fa fa-trash"></span>
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </table>

            <!-- tombol tambah DI BAWAH tabel -->
            <a href="tambah.php" class="btn btn-primary">
                <i class="fa fa-plus"></i> Tambah
            </a>

        </div>
    </div>
</div>

</body>
</html>
