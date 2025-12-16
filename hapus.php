<?php
require_once('koneksi.php');
// untuk Hapus data barang berdasarkan id barang
// yang dikirim dengan method GET

$id  = $_GET['id'];
$sql = "DELETE FROM barangmasuk WHERE id_barang = ?";
$row = $koneksi->prepare($sql);
$row->execute(array($id));

echo '<script>alert("Berhasil Hapus Data");window.location="readbarang.php"</script>';
?>
