<?php
require_once('koneksi.php');

// berikut script untuk proses edit barang ke database
if (!empty($_POST['namabarang'])) {
    // menangkap data post
    $namabarang = $_POST['namabarang'];
    $stok       = $_POST['stok'];
    $harga      = $_POST['harga'];
    $tanggal    = $_POST['tanggal'];
    $id         = $_POST['id_barang'];

    $data[] = $namabarang;
    $data[] = $stok;
    $data[] = $harga;
    $data[] = $tanggal;
    $data[] = $id;

    // simpan data barang
    $sql = "UPDATE barangmasuk SET namabarang=?, stok=?, harga=?, tanggal=? WHERE id_barang=?";
    $row = $koneksi->prepare($sql);
    $row->execute($data);

    // redirect
    echo '<script>alert("Berhasil Edit Data");window.location="readbarang.php"</script>';
}

// menampilkan data barang berdasarkan id barang
$id  = $_GET['id'];
$sql = "SELECT * FROM barangmasuk WHERE id_barang=?";
$row = $koneksi->prepare($sql);
$row->execute(array($id));
$hasil = $row->fetch();
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>Edit Barang - <?php echo $hasil['namabarang']; ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>

<div class="container">
    <br>
    <h3>Edit Barang - <?php echo $hasil['namabarang']; ?></h3>
    <br>

    <div class="row">
        <div class="col-lg-6">
            <form action="" method="POST">
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text"
                           value="<?php echo $hasil['namabarang']; ?>"
                           class="form-control"
                           name="namabarang">
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number"
                           value="<?php echo $hasil['stok']; ?>"
                           class="form-control"
                           name="stok">
                </div>

                <div class="form-group">
                    <label>Harga Barang</label>
                    <input type="text"
                           value="<?php echo $hasil['harga']; ?>"
                           class="form-control"
                           name="harga">
                </div>

                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date"
                           value="<?php echo $hasil['tanggal']; ?>"
                           class="form-control"
                           name="tanggal">
                </div>

                <input type="hidden"
                       value="<?php echo $hasil['id_barang']; ?>"
                       name="id_barang">

                <button class="btn btn-primary btn-md" name="create">
                    <i class="fa fa-edit"></i> Update
                <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

			</head>
			<body>
			  <div class="container">
				<h3>Edit Barang : <?php echo $hasil['namabarang']; ?></h3>

				<div class="row">
				  <div class="col-lg-6">
					<form action="" method="POST">
					  <div class="form-group">
						<label>Nama Barang</label>
						<input type="text"
							   value="<?php echo $hasil['namabarang']; ?>"
							   class="form-control"
							   name="namabarang">
					  </div>

					  <div class="form-group">
						<label>Stok</label>
						<input type="number"
							   value="<?php echo $hasil['stok']; ?>"
							   class="form-control"
							   name="stok">
					  </div>

					  <div class="form-group">
						<label>Harga Barang</label>
						<input type="text"
							   value="<?php echo $hasil['harga']; ?>"
							   class="form-control"
							   name="harga">
					  </div>

					  <div class="form-group">
						<label>Tanggal</label>
						<input type="date"
							   value="<?php echo $hasil['tanggal']; ?>"
							   class="form-control"
							   name="tanggal">
					  </div>

					  <input type="hidden"
							 value="<?php echo $hasil['id_barang']; ?>"
							 name="id_barang">

					  <button class="btn btn-primary btn-md" name="create">
						<i class="fa fa-edit"></i> Update
					  </button>
					</form>
				  </div>
				</div>
			  </div>
			</body>
			</html>
