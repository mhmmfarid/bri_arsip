<?php
include "../Konfigurasi/koneksi.php";

$cif = $_POST['cif'];
$nama = $_POST['nama_nasabah'];
$rekening = $_POST['no_rekening'];
$plafond = $_POST['plafond'];
$pinjaman = $_POST['jenis_pinjaman'];
$tob = $_POST['tob'];
$tanggal_keluar = $_POST['tanggal_keluar'];
$petugas = $_POST['petugas'];

$simpan = mysqli_query($koneksi,"INSERT INTO tb_berkas_keluar VALUES('$cif','$nama','$rekening','$plafond','$pinjaman','$tob','$tanggal_keluar','$petugas')");

if($simpan){
    header('location:../tampil_berkas_keluar.php');
}
else{
    echo("Data Gagal Tersimpan");
}
?>
