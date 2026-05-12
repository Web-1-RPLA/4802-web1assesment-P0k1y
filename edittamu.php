<?php
require_once "koneksi.php";

$id = $_GET['id'];

$sql = "SELECT * FROM  tamu WHERE id = '$id'";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);
?>

<html>
    <head></head>
    <body>
        <div class="container">
            <h1>Tambah Tamu Baru</h1>
            <form action="prossesedittamu.php" method="POST">
                <input type="hidden" name="id" value="<?= $id ?>">

                Nama Lengkap <br>
                <input type="text" name="nama" id="nama" value="<?php echo $row['nama'];?>">
                <br>
                No KTP <br>
                <input type="text" name="ktp" id="ktp" value="<?php echo $row['no_ktp'];?>">
                
                <br>
                Nomor HP <br>
                <input type="text" name="nomor" id="nomor" value="<?php echo $row['no_hp'];?>">
                
                <br>
                Alamat <br>
                <input type="text" name="alamat" id="alamat" value="<?php echo $row['alamat'];?>">
                
                <br>
                <input type="submit" value="Simpan Tamu">
                <a href="tamu.php">Batal</a>
            </form>
        </div>
    </body>
</html>