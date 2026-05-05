<?php
include "../Konfigurasi/koneksi.php";

$cif = $_POST['cif'];
$nama = $_POST['nama_nasabah'];
$rekening = $_POST['no_rekening'];
$pinjaman = $_POST['jenis_pinjaman'];
$tob = $_POST['tob'];
$tanggal_masuk = $_POST['tanggal_masuk'];
$alamat_lemari = $_POST['alamat_lemari'];
$petugas = $_POST['petugas'];

$simpan = mysqli_query($koneksi,"INSERT INTO tb_berkas_masuk VALUES('$cif','$nama','$rekening','$pinjaman','$tob','$tanggal_masuk','$alamat_lemari','$petugas')");

if($simpan){
    header('location:../tampil_berkas_masuk.php');
}
else{
    echo("Data Gagal Tersimpan");
}
?>
