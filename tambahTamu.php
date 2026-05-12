<html>
    <head>
    </head>
    <body>
        <div class="box">
            <h1>Tambah Tamu Baru</h1>
            <form action="prosesTamu.php" method="POST">
                Nama Lengkap <br>
                <input type="text" name="nama" id="nama" size="40">
                <br>
                No KTP <br>
                <input type="text" name="ktp" id="ktp" size="40">
                
                <br>
                Nomor HP <br>
                <input type="text" name="nomor" id="nomor" size="40">
                
                <br>
                Alamat <br>
                <input type="text" name="alamat" id="alamat" size="40">
                
                <br>
                <input type="submit" value="Simpan Tamu">
                <a href="tamu.php">Batal</a>
            </form>
        </div>
    </body>
</html>