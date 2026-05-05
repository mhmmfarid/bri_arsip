<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BRI List Pajak</title>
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

        .list_pajak {
            margin: 20px auto;
            padding: 20px;
            max-width: 90%;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
        }


        .list_pajak img {
            align-items: center;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        table th, table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }

        table th {
            background-color: #D9D9D9;
            color: #111;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        .actions a {
            text-decoration: none;
            color: #00509F;
            margin-right: 10px;
        }

        .actions a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 10px 20px;
                text-align: center;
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
    <div class="navbar">
        <div class="logo">
            <a href="#"><img src="../image/bri-logo.png" alt="bri-logo" width="100" height="50"></a>
        </div>
        <div class="navbar-center">
            <ul>
                <li><a href="tampil_pajak.php" class="active">Home</a></li>
                <li><a href="input_pajak.php">Pajak</a></li>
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
        <h4>List Pajak Polres</h4>
    </div>

    <div class="list_pajak">
        <img src="../image/logo-pt-bri.png" alt="logo-pt-bank-bri" width="300">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NAMA INSTANSI</th>
                        <th>NAMA PAJAK</th>
                        <th>JUMLAH</th>
                        <th>TANGGAL</th>
                        <th colspan="2">Aksi</th>
                    </tr>
                </thead>
                <?php
                include "../Konfigurasi_pajak/koneksi.php";


               
                $tampil =mysqli_query($koneksi,"SELECT * FROM tb_pajak");
                // $no=0;
                while($data =mysqli_fetch_array($tampil)){
                // $no++;
                ?>

                <tbody>
                    <tr>
                        <td><?php echo $data['id_pajak']; ?></td>
                        <td><?php echo $data['nama_instansi']; ?></td>
                        <td><?php echo $data['nama_pajak']; ?></td>
                        <td><?php echo $data['jumlah']; ?></td>
                        <td><?php echo $data['tanggal']; ?></td>
                        <td class="actions">
                            <a href='edit_pajak.php?id_pajak="<?php echo $data['id_pajak'] ?>"'><button>Edit</button></a>
                          </td>
                        <td>
                          <a href='hapus_pajak.php?id_pajak="<?php echo $data['id_pajak'] ?>"'><button>Hapus</button></a>
                        </td>
                    </tr>
                </tbody>
        
<?php
}
?>  
            </table>
        </div>
    </div>
</body>
</html>
