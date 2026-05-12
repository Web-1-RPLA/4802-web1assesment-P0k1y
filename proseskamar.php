<?php
require_once "koneksi.php";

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
    $sql = "INSERT INTO tamu(nama, no_ktp, no_hp, alamat) VALUE ('$_POST[nama]','$_POST[ktp]', '$_POST[nomor]', '$_POST[alamat]')";

if (mysqli_query($conn, $sql)){
    header("Refresh:3;url=index.php");
    echo "<p>Data berhasil  disimpan</p>";
}else{
    echo "<p>Ups, data gagal disimpan :</p>";
}
?>
