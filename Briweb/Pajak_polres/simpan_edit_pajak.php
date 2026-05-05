<?php
include "../konfigurasi_pajak/koneksi.php";

$id_pajak = $_POST['id_pajak'];
$nama_instansi = $_POST['nama_instansi'];
$nama_pajak = $_POST['nama_pajak'];
$jumlah = $_POST['jumlah'];
$tanggal = $_POST['tanggal'];

$ubah=mysqli_query($koneksi,"UPDATE tb_pajak SET id_pajak = '$id_pajak', nama_instansi = '$nama_instansi', nama_pajak = '$nama_pajak', jumlah = '$jumlah', tanggal = '$tanggal' WHERE id_pajak = '$id_pajak' ");


if($ubah){
    header('location:tampil_pajak.php');
}
else{
    echo("Data Gagal Tersimpan");
}
?>
