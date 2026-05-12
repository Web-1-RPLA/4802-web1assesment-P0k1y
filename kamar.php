


<html lang="en">
<head>

</head>
<body>
<script>
        function confirmDelete(id){
            if(confirm("Hapus data ini?") == true){
                window.location.href = 'hapuskamar.php?id=' + id;
            }
        }
    </script>

    <div class="container">
        <h1>DATA KAMAR</h1>
        <br>
        <a href="index.php">Home</a>
        <a href="tambahkamar.php">Tambah Kamar</a>
<?php
require_once "koneksi.php";

$sql = "SELECT * FROM  kamar ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (!$result){
    die("Error: . mysql_error($conn)");
}

if (empty(mysqli_fetch_array($result))){
    
    echo "<br>Belum ada data tamu";
    
}else{
?>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Nomor Kamar</th>
                <th>Tipe</th>
                <th>Harga/Malam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php






if (mysqli_num_rows($result)){
    $nomor = 0;
    while($row = mysqli_fetch_array($result)){
        $nomor ++;
    

?>
            <tr>
                <td><?php echo $nomor;?></td>
                <td><?php echo $row[1];?></td>
                <td><?php echo $row[2];?></td>
                <td><?php echo $row[3];?></td>
                <td><?php echo $row[4];?></td>
                <td><a href="edittamu.php?id=<?php echo $row['id'];?>">Edit</a>
                    <a href="hapustamu.php?id=<?php echo $row['id'];?>"  onclick="confirmDelete(<?php echo $row['id'];?>)">Hapus</a>
                </td>
            </tr>
<?php
    }
}}
?>
        </table>
    </div>
</body>
</html>