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

$ubah=mysqli_query($koneksi,"UPDATE tb_berkas_masuk SET cif = '$cif', nama_nasabah = '$nama', no_rekening = '$rekening', jenis_pinjaman = '$pinjaman', tob = '$tob', tanggal_masuk ='$tanggal_masuk', alamat_lemari = '$alamat_lemari', petugas = '$petugas' WHERE cif = '$cif' ");

if($ubah)
{
    header('location:../tampil_berkas_masuk.php');
}
else
{
echo ("Data gagal Diubah");
}

?>    