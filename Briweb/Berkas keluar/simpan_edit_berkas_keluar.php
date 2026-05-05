<?php
include "../Konfigurasi/koneksi.php";

$cif = $_POST['cif'];
$nama = $_POST['nama_nasabah'];
$rekening = $_POST['no_rekening'];
$pinjaman = $_POST['jenis_pinjaman'];
$tob = $_POST['tob'];
$tanggal_keluar = $_POST['tanggal_keluar'];
$petugas = $_POST['petugas'];

$ubah=mysqli_query($koneksi,"UPDATE tb_berkas_keluar SET cif = '$cif', nama_nasabah = '$nama', no_rekening = '$rekening', jenis_pinjaman = '$pinjaman', tob = '$tob', tanggal_keluar ='$tanggal_keluar', petugas = '$petugas' WHERE cif = '$cif' ");

if($ubah)
{
    header('location:../tampil_berkas_keluar.php');
}
else
{
echo ("Data gagal Diubah");
}

?>    