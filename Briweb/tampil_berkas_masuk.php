<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berkas masuk</title>
    <link rel="stylesheet" href="style2.css" />
    <!-- Boxicons CSS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link flex href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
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
            background: url('image/background.png');
            background-repeat: repeat-y;
            background-size: cover;
            height: 100vh;
        }

        .logo {
            display: flex;
            align-items: center;
        }


        input::placeholder {
        text-align: center; /* Bisa diganti dengan left atau right */
      }

      /* .search {
        padding-left: 700px; 
        padding-top: 5px; 
      } */

      /* .search button{
        background-color: #007BFF; 
        color: white;     
        border: none;      
        padding: 5px 8px;     
        font-size: 10px;       
        border-radius: 5px;      
        cursor: pointer;          
      } */


        .content {
        margin-left: 280px;
        flex-grow: 1;
        padding: 0px;
        overflow-y: auto;
        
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

        .list_arsip {
            margin: 20px auto;
            padding: 20px;
            max-width: 90%;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
        }


        .list_arsip img {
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
    <nav class="sidebar locked">
        <div class="logo_items flex">
          <span class="nav_image">
            <img src="image/logo-kecil.png" alt="logo_img" />
          </span>
          <span class="logo_name">BRIWEB</span>
          
        </div>
  
        <div class="menu_container">
          <div class="menu_items">
            <ul class="menu_item">
              <!-- <div class="menu_title flex">
                <span class="title">Dashboard</span>
                <span class="line"></span>
              </div>
              <li class="item">
                <a href="HomeArsip.php" class="link flex">
                  <i class="bx bx-home-alt"></i>
                  <span>Overview</span>
                </a>
              </li>
            </ul> -->
  
            <ul class="menu_item">
              <div class="menu_title flex">
                <span class="title">Arsip</span>
                <span class="line"></span>
              </div>
              <li class="item">
                <a href="tampil_berkas_masuk.php" class="link flex">
                <i class="fa-solid fa-folder"></i>
                  <span>Berkas Masuk</span>
                </a>
              </li>
              <li class="item">
                <a href="tampil_berkas_keluar.php" class="link flex">
                <i class="fa-solid fa-folder"></i>
                  <span>Berkas Keluar</span>
                </a>
              </li>
            </ul>
  
            <ul class="menu_item">
             
              <li class="item">
                <span></span>
              </li>
            </ul>
          </div>
  
          <div class="sidebar_profile flex">
            <span class="logout-logo">
            <a href="Logout.php" class="link flex">
                <i class="fa-solid fa-right-from-bracket"></i>
                  <span>Logout</span>
                </a>
            </span>
          </div>
        </div>
      </nav>
    

    <div class="content">
    <div class="header">
        <img src="image/bri-1.png" alt="bri-logo-1" width="100">
        <h4>List Arsip Berkas Masuk</h4>
    </div>

    <!-- <div class="search">
        <input type="text" name="bcari" placeholder="Cari data" />
        <button >Cari Data</button>
      </div> -->

    <div class="list_arsip">
        <img src="image/logo-pt-bri.png" alt="logo-pt-bank-bri" width="300">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>CIF</th>
                        <th>NAMA</th>
                        <th>NO REKENING</th>
                        <th>JENIS PINJAMAN</th>
                        <th>TOB</th>
                        <th>TANGGAL</th>
                        <th>ALAMAT LEMARI</th>
                        <th>PETUGAS</th>
                        <th colspan="2">Aksi</th>
                    </tr>
                </thead>
                <?php
                include "./Konfigurasi/koneksi.php";


               
                $tampil =mysqli_query($koneksi,"SELECT * FROM tb_berkas_masuk");
                $no=0;
                while($data =mysqli_fetch_array($tampil)){
                $no++;
                ?>


                <tbody>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $data['cif']; ?></td>
                        <td><?php echo $data['nama_nasabah']; ?></td>
                        <td><?php echo $data['no_rekening']; ?></td>
                        <td><?php echo $data['jenis_pinjaman']; ?></td>
                        <td><?php echo $data['tob']; ?></td>
                        <td><?php echo $data['tanggal_masuk']; ?></td>
                        <td><?php echo $data['alamat_lemari']; ?></td>
                        <td><?php echo $data['petugas']; ?></td>
                        <td class="actions">
                            <a href='./Berkas masuk/edit_berkas_masuk.php?cif="<?php echo $data['cif'] ?>"'><button>Edit</button></a>
                          </td>
                        <td>
                          <a href='./Berkas masuk/hapus_berkas_masuk.php?cif="<?php echo $data['cif'] ?>"'><button>Hapus</button></a>
                        </td>
                    </tr>
                    
                </tbody>
                

<?php
}
?>  
            </table>
        </div>
        <a href="./Berkas masuk/input_berkas_masuk.php"><button class="btn-block">Tambah Data</button></a>
    </div>
    </div>
    
</body>
</html>
    