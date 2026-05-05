<?php
    include "../konfigurasi_pajak/koneksi.php";
    if(isset($_GET['id_pajak'])){
        $id_pajak = $_GET['id_pajak'];
        $hapus = mysqli_query($koneksi,"DELETE FROM tb_pajak WHERE id_pajak = $id_pajak");
    
    if($hapus){
        header("location:tampil_pajak.php");
    }else{
        die("Data Tidak Ada");
    }

}
?>