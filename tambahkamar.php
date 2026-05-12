<html>
    <head>
    </head>
    <body>
        <div class="box">
            <h1>Tambah Kamar Baru</h1>
            <form action="proseskamar.php" method="POST">
                Nomor Kamar <br>
                <input type="text" name="kamar" id="kamar" size="40">
                <br>
                Tipe <br>
                <select name="tipe">
                    <option value="1">Single</option>
                    <option value="2">Double</option>
                    <option value="3">Suite</option>
                </select>
                
                <br>
                Harga/Malam <br>
                <input type="text" name="permalam" id="permalam" size="40">
                
                <br>
                Status <br>
                <select name="status" id="status">
                    <option value="1">Tersedia</option>
                    <option value="2">Terisi</option>
                    
                </select>
                
                <br>
                <input type="submit" value="Simpan Kamar">
                <a href="kamar.php">Batal</a>
            </form>
        </div>
    </body>
</html>