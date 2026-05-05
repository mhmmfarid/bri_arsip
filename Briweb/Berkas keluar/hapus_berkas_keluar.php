<?php
    include "../Konfigurasi/koneksi.php";
    if(isset($_GET['cif'])){
        $cif = $_GET['cif'];
        $hapus = mysqli_query($koneksi,"DELETE FROM tb_berkas_keluar WHERE cif = $cif");
    
    if($hapus){
        header("location:../tampil_berkas_keluar.php");
    }else{
        die("Data Tidak Ada");
    }
}
?>
