<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BRI Pajak</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: url('../image/background.png');
        background-repeat: no-repeat;
        background-size: cover;
        height: 100vh;
    }

    .navbar {
        width: 100%;
        background-color: #041525;
        color: #8693A1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 50px;
    }

    .logo {
        display: flex;
        align-items: center;
    }

    .navbar-center {
        display: flex;
        justify-content: center;
        flex: 1;
    }

    .navbar ul {
        list-style: none;
        display: flex;
    }

    .navbar ul li {
        margin: 0 15px;
    }

    .navbar ul li a {
        text-decoration: none;
        color: #8693A1;
    }

    .navbar ul li a:hover {
        color: #fff;
    }

    .navbar ul li a.active {
        color: #00509F;
        border-bottom: 2px solid #00509F;
    }

    .header {
        font-size: 2rem;
        font-weight: bold;
        color: #fff;
        padding: 3rem;
        display: flex;
        text-align: left;
    }

    .header h4 {
        margin: 1rem;
    }

    .login-form {
        color: white;
        display: flex;
        justify-content: center;
        padding: 5rem;
    }

    .login-form form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        width: 100%;
        max-width: 800px;
    }

    .input-group {
        display: flex;
        flex-direction: column;
    }


    .login-form label {
        margin-bottom: 5px;
        font-size: 14px;
        color: #ffffff;
        display: block;
    }

    .login-form input {
        width: 400px;
        padding: 10px;
        border: none;
        border-radius: 5px;
        font-size: 16px;
    }

    .login-form button {
        width: 100%;
        padding: 10px;
        background-color: #1058AC;
        border: none;
        color: white;
        font-size: 18px;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .login-form button:hover {
        background-color: #0d4481;
        color: rgb(190, 190, 190);
    }

    @media (max-width: 768px) {
        .navbar {
            flex-direction: column;
            padding: 10px 20px;
            text-align: center;
        }

        .login-form .input-group {
            top: -50px;
        }

        .navbar-center ul {
            flex-direction: column;
            align-items: center;
        }

        .navbar ul li {
            margin: 10px 0;
        }

        body {
            height: auto;
            background-position: center;
        }

        .login-form form {
            display: flex;
            align-items: center;
            flex-direction: column;
        }

        .login-form {
            padding: 1rem;
        }

        .header {
            font-size: 2rem; 
            padding: 1rem;
            text-align: center; 
            display: flex;
            flex-direction: column;
            align-items: center; 
        }

}

</style>
</head>
<body>
<?php
include "../konfigurasi_pajak/koneksi.php";
    $id_pajak =$_GET['id_pajak'];
    $tampil = mysqli_query($koneksi, "SELECT * FROM tb_pajak WHERE id_pajak = $id_pajak");
    while($data= mysqli_fetch_array($tampil))
    {
?>






    <div class="navbar">
        <div class="logo">
            <a href="#"><img src="../image/bri-logo.png" alt="bri-logo" width="100" height="50"></a>
        </div>
        <div class="navbar-center">
            <ul>
                <li><a href="tampil_pajak.php">Home</a></li>
                <li><a href="logout_pajak.php">Logout</a></li>

            </ul>
        </div>
        <div class="alerts">
            <ul>
                <li><a href="#">Alerts <i class="fa-solid fa-bell"></i></a></li>
            </ul>
        </div>
    </div>

    <div class="header">
        <img src="../image/bri-1.png" alt="bri-logo-1" width="100">
        <h4>Input Pajak Polres</h4>
    </div>

    <div class="login-form">
        <form name="Fpajak" method="POST" action="simpan_edit_pajak.php">
            <div class="input-group">
                <label for="id_pajak">ID PAJAK</label>
                <input type="text" id="id_pajak" name="id_pajak"  value="<?php echo $data['id_pajak'] ?>"  placeholder="Nama Instansi" readonly>
            </div>
            <div class="input-group">
                <label for="nama_instansi">NAMA INSTANSI</label>
                <input type="text" id="nama_instansi" name="nama_instansi" value="<?php echo $data['nama_instansi'] ?>" placeholder="Nama Instansi" required>
            </div>
            <div class="input-group">
                <label for="nama_pajak">NAMA PAJAK</label>
                <input type="text" id="nama_pajak" name="nama_pajak" value="<?php echo $data['nama_pajak'] ?>" placeholder="Nama Pajak" required>
            </div>
            <div class="input-group">
                <label for="jumlah">JUMLAH</label>
                <input type="number" id="jumlah" name="jumlah"  value="<?php echo $data['jumlah'] ?>" placeholder="Jumlah" required>
            </div>
            <div class="input-group">
                <label for="tanggal">TANGGAL</label>
                <input type="datetime-local" id="tanggal" name="tanggal" value="<?php echo $data['tanggal'] ?>" placeholder="Tanggal" required>
            </div>
            <div class="input-group" style="grid-column: span 2;">
                <button type="submit"><a href="" style="color: #fff; ">Update</a></button>
            </div>
        </form>




<?php
    }
?>

    </div>
    
</body>
</html>
