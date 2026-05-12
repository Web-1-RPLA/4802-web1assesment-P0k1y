<?php

require_once"koneksi.php";


$sql = "DELETE from tamu where id =". $_GET['id'];

if(mysqli_query($conn, $sql)){
    header("refresh:3;url=index.php");
    echo "<p>Data berhasil di hapus </p>";
}else{
    echo "<p>Data gagal di hapus</p>";
}


?>