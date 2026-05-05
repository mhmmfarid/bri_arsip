<?php
include "../konfigurasi_pajak/koneksi.php";

$id_pajak = $_POST['id_pajak'];
$nama_instansi = $_POST['nama_instansi'];
$nama_pajak = $_POST['nama_pajak'];
$jumlah = $_POST['jumlah'];
$tanggal = $_POST['tanggal'];


$simpan = mysqli_query($koneksi,"INSERT INTO tb_pajak VALUES('$id_pajak','$nama_instansi','$nama_pajak','$jumlah','$tanggal')");

if($simpan){
    header('location:tampil_pajak.php');
}
else{
    echo("Data Gagal Tersimpan");
}
?>
