<?php
require_once('koneksi.php');

// tampilkan error (WAJIB SAAT DEBUG)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// proses simpan data
if (isset($_POST['create'])) {

    $namabarang = $_POST['namabarang'];
    $stok       = $_POST['stok'];
    $harga      = $_POST['harga'];
    $tanggal    = $_POST['tanggal'];

    $sql = "INSERT INTO barangmasuk (namabarang, stok, harga, tanggal)
            VALUES (:namabarang, :stok, :harga, :tanggal)";

    $stmt = $koneksi->prepare($sql);
    $stmt->bindParam(':namabarang', $namabarang);
    $stmt->bindParam(':stok', $stok);
    $stmt->bindParam(':harga', $harga);
    $stmt->bindParam(':tanggal', $tanggal);

    $stmt->execute();
	echo '<script>alert("Berhasil Tambah Data");window.location="readbarang.php"</script>';
    
}
?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>

<div class="container">
    <br>
    <h3>Tambah Barang</h3>
    <br>

    <div class="row">
        <div class="col-lg-6">
            <form action="" method="POST">
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" class="form-control" name="namabarang" required>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" class="form-control" name="stok" required>
                </div>

                <div class="form-group">
                    <label>Harga Barang</label>
                    <input type="text" class="form-control" name="harga" required>
                </div>

                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" required>
                </div>

                <button class="btn btn-primary btn-md" name="create">
                    <i class="fa fa-plus"></i> Create
                </button>

                <a href="readbarang.php" class="btn btn-secondary btn-md">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
