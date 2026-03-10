<?php
//namespace interface
namespace App\interfaces{
    interface cetaklaporan{
        public function Cetak();
    }
}

//namespace model
namespace App\models{
    class stock{ private $conn;
    public function __construct($conn){$this->conn=$conn;}
    public function getallstock(){$query=mysqli_query($this->conn,"SELECT*FROM stock");
    return mysqli_fetch_all($query,MYSQLI_ASSOC);}
    }
}

//namespace features
namespace App\features{
    use App\models\stock;
    use App\interfaces\cetaklaporan;

    class laporan{
        protected $conn;
       public function __construct($conn){$this->conn=$conn;}
       public function judul(){
        return "laporan sistem inventori";
       } 
    }
    class laporanstock extends laporan implements cetaklaporan
    {
        private $stockmodel;

        public function __construct($conn)
        {
            parent::__construct($conn);
            $this->stockmodel= new stock($conn);
        }
    //polymorphism
    public function judul(){
        return "laporan stock barang";
       } 
public function semuastock(){
    return $this->stockmodel->getallstock();
}
public function Cetak(){
 return $this->semuastock();   
}
//overloading
public function __call($name, $arguments){
    return "method 4 name tidak tersedia";
}
        }

}

namespace{

$conn = mysqli_connect("localhost","root","","stokbarang");

use App\features\laporanstock;
$laporan= new laporanstock($conn);
$datastock= $laporan->cetak();

?>
<!DOCTYPE html>
<html>
    <head>
        <title> Laporan Stock</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            @media print{button{display:none;}}
        </style>
    </head>
    <body>
        <div class="container mt-4">
            <h2><?= $laporan->judul(); ?></h2>
            <button onclick="window.print()"
            class="btn btn-primary mb-3">Cetak Laporan</button>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i=1; foreach($datastock as $data){?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= $data['namabarang']; ?></td>
                    <td><?= $data['kategori']; ?></td>
                    <td><?= $data['stock']; ?></td>
                </tr>
                <?php }?>
                </tbody>
            </table>
        </div>
    </body>
</html>
<?php
}
?>