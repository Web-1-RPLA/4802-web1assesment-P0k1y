<html>
    <head>
    </head>
    <body>
        <div class="box">
            <h1>Tambah Kamar Baru</h1>
            <form action="proseskamar.php" method="POST">
                Nomor Kamar <br>
                <input type="text" name="nama" id="nama" size="40">
                <br>
                Tipe <br>
                <select name="kategori">
                    <option value="1">Olahraga</option>
                    <option value="2">Politik</option>
                </select>
                
                <br>
                Nomor HP <br>
                <input type="text" name="nomor" id="nomor" size="40">
                
                <br>
                Alamat <br>
                <input type="text" name="alamat" id="alamat" size="40">
                
                <br>
                <input type="submit" value="Simpan Kamar">
                <a href="kamar.php">Batal</a>
            </form>
        </div>
    </body>
</html>