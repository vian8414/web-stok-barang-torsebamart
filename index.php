<?php
require 'koneksi.php';
require 'cek.php';


?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Stock Barang</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>select:invalid{color: gray;}
        option{color: black;}
        </style>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="index.php">TorsebaMart</a>
            
            <!-- Navbar-->
           
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link" href="index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Stock Barang
                            </a>
                            <a class="nav-link" href="masuk.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Barang Masuk
                            </a>
                            <a class="nav-link" href="keluar.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Barang Keluar
                            </a>
                            <a class="nav-link" href="laporan.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Laporan Stock
                            </a>
                            </a>
                            <a class="nav-link" href="logout.php">
                                Logout
                            </a>


                            
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="layout-static.html">Static Navigation</a>
                                    <a class="nav-link" href="layout-sidenav-light.html">Light Sidenav</a>
                                </nav>
                            </div>
                            
                            
                    </div>
                  
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Stock Barang</h1>

                        <div class="card mb-4">
                            <div class="card-header">
                               <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                                Tambah Barang
                            </button>
                            </div>

                            <!-- The Modal -->
                            <div class="modal" id="myModal">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                <!-- Modal Header -->
                                <div class="modal-header">
                                    <h4 class="modal-title">Tambah barang</h4>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <!-- Modal body -->
                                 <form method="post">
                                <div class="modal-body">
                                    <input type="text" name="namabarang" placeholder="Nama barang" class="form-control" required>
                                    <br>
                                    <select name="kategori" class="form-control"required>
                                    <option value=""disabled selected hidden>pilih kategori</option>
                                    <option value="makanan">Makanan</option>
                                    <option value="minuman">Minuman</option>
                                    <option value="alat">Alat</option>
                                    <option value="obat">Obat</option>
                                    </select>
                                    <br>
                                    <input type="number" name="stock" placeholder="Stock barang" class="form-control"required>
                                    <br>
                                    <button type="submit"class="btn btn-primary" name="addbarang">simpan</button>
                                </div>
                                </form>
                                </div>
                            </div>
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        
                                       <tr>
                                            <th>ID</th>
                                            <th>Nama Barang</th>
                                            <th>Kategori</th>
                                            <th>Stock</th>
                                            <th>Aksi</th>
                                           
                                        </tr>
                                        
                                    
                                    </thead>
                                    <tbody> 
                                    <?php 
                                    $i= 1;
                                        $ambilalldatastock= mysqli_query($conn, "SELECT*FROM stock");
                                        while ($data=mysqli_fetch_array($ambilalldatastock)){
                                            
                                            $namabarang=$data['namabarang'];
                                            $kategori=$data['kategori'];
                                            $stock=$data['stock'];
                                            $idbarang=$data['idbarang'];
                                        ?>
                                     
                                        <tr>
                                            <td><?= $i++;?></td>
                                            <td><?= $namabarang;?></td>
                                            <td><?= $kategori;?></td>
                                            <td><?= $stock;?></td>
                                            
                                        
                                        
                                        <td>
                                        <button type="button" class="btn btn-warning me-2" data-bs-toggle="modal" data-bs-target="#edit<?= $idbarang; ?>">Edit</button>
                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#hapus<?= $idbarang; ?>">Delete</button>
                                        </td>
                                        </tr>
                                        
                                        <div class="modal fade" id="edit<?= $idbarang; ?>">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                        <div class="modal-header">
                                        <h4 class="modal-title">Edit Barang: </h4>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="post">
                                        <div class="modal-body">
                                            <label>Nama Barang</label>
                                            <input type="text"name="namabarang" value="<?=$namabarang;  ?>"class= "form-control" required>
                                            <br>
                                            <label>Stock</label>
                                            <input type="number"name="stock" value="<?=$stock;  ?>"class="form-control" required>
                                            <br>
                                            <input type="hidden"name="idbarang" value="<?=$idbarang;  ?>"class="form-control" required>
                                            <br>
                                            <button type="submit" class="btn btn-primary" name="updatebarang">simpan perubahan</button>
                                            </div>
                                        </form>
                                        </div>
                                        </div>
                                        </div>
                                        <div class="modal fade" id="hapus<?= $idbarang; ?>">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                        <div class="modal-header">
                                        <h4 class="modal-title">Hapus Barang: </h4>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="post">
                                        <div class="modal-body"> apakah anda yakin ingin menghapus **<?= $namabarang; ?>**?
                                        <input type="hidden" name="idbarang" value="<?= $idbarang; ?>"class="form-control" required>
                                        <br>
                                        <br>
                                        <button type="submit" class="btn btn-danger" name="hapusbarang">Hapus</button>
                                        </div>
                                        </form>
                                        </div>
                                        </div>
                                        </div>
                                        <?php
                                         };
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>
                
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
    </body>
</html>
