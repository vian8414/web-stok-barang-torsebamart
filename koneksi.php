<?php

session_start();

//koneksi ke database
$conn = mysqli_connect("localhost","root","","stokbarang");

//menambahkan barang baru
if(isset($_POST['addbarang'])){
    $namabarang= $_POST['namabarang'];
    $kategori= $_POST['kategori'];
    $stock= $_POST['stock'];

    $addtotable= mysqli_query($conn,"insert into stock(namabarang,kategori,stock)values('$namabarang','$kategori','$stock')");
    if($addtotable){
        header ('location:index.php');
    } else{
        echo 'gagal';
        header ('location:index.php');
    }
};

//menambahakan barang masuk
if(isset($_POST['barangmasuk'])){
    $barangnya= $_POST['barangnya'];
    $keterangan= $_POST['keterangan'];
    $jumlah=$_POST['jumlah'];

    $cekstocksekarang=mysqli_query($conn, "SELECT * FROM stock where idbarang='$barangnya'");
    $datanya= mysqli_fetch_array($cekstocksekarang);

    $stocksekarang= $datanya['stock'];
    $jumlahstock= $stocksekarang+$jumlah;

    $addtomasuk=mysqli_query($conn,"insert into masuk(idbarang, jumlah, keterangan) values('$barangnya','$jumlah', '$keterangan')");
    $updatestockmasuk=mysqli_query($conn,"update stock SET stock='$jumlahstock' where idbarang='$barangnya'");
    if($addtomasuk&&$updatestockmasuk){
        header ('location:masuk.php');
    } else{
        echo 'gagal';
        header ('location:masuk.php');
    }
}
//menambahakan barang keluar
if(isset($_POST['barangkeluar'])){
    $barangnya= $_POST['barangnya'];
    $penerima= $_POST['penerima'];
    $jumlah=$_POST['jumlah'];

    $cekstocksekarang=mysqli_query($conn, "SELECT * FROM stock where idbarang='$barangnya'");
    $datanya= mysqli_fetch_array($cekstocksekarang);

    $stocksekarang= $datanya['stock'];
    $jumlahstock= $stocksekarang-$jumlah;

    $addtokeluar=mysqli_query($conn,"insert into keluar(idbarang, jumlah, penerima) values('$barangnya','$jumlah', '$penerima')");
    $updatestockmasuk=mysqli_query($conn,"update stock SET stock='$jumlahstock' where idbarang='$barangnya'");
    if($addtokeluar&&$updatestockkeluar){
        header ('location:keluar.php');
    } else{
        echo 'gagal';
        header ('location:keluar.php');
    }
}
if(isset($_POST['updatebarang'])){
    $idbarang= $_POST['idbarang'];
    $namabarang= $_POST['namabarang'];
    $stock=$_POST['stock'];

    $update= mysqli_query($conn,"UPDATE stock SET namabarang='$namabarang',stock='$stock' WHERE idbarang='$idbarang'");
    if($update){
        header('location:index.php');
    } else {
        echo 'gagal update data';
        header('location:index.php');
    }
}

if(isset($_POST['hapusbarang'])){
    $idbarang= $_POST['idbarang'];
    
    $update= mysqli_query($conn,"DELETE FROM stock WHERE idbarang='$idbarang'");
    if($update){
        header('location:index.php');
    } else {
        echo 'gagal update data';
        header('location:index.php');
    }
}
?>
