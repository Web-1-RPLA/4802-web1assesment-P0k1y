<?php


require_once"koneksi.php";

if(empty($_POST['nama'])){
    echo "<p>Nama tidak boleh kosong</p>";
    exit();
}

if(empty($_POST['ktp'])){
    echo "<p>No KTP tidak boleh kosong</p>";
    exit();
}

if(empty($_POST['nomor'])){
    echo "<p>No HP tidak boleh kosong</p>";
    exit();
}

if(empty($_POST['alamat'])){
    echo "<p>Alamat tidak boleh kosong</p>";
    exit();
}

$nama = $_POST['nama'];
$ktp = $_POST['ktp'];
$nomor =  $_POST['nomor'];
$alamat = $_POST['alamat'];



$sql = "UPDATE kamar set nama='$nama', no_ktp='$ktp', no_hp = '$alamat' Where id = '$_POST[id]'";


if (mysqli_query($conn, $sql)){
    header("refresh:3;url=index.php");
    echo "<p>data berhasil di simpan </p>";
    }else{
        echo "<p>Ups, data gagal di simpan :(</p>";
    }





?>