<!DOCTYPE html>
<html>
    <head>
        <style>
        form { border: 2px solid pink; padding: 15px; width: 400px; }
        </style>
    </head>
    <body>
        <h2> Masukkan Data </h2>
        <form action="proses_simpan.php" method="POST" enctype="multipart/form-data">

            Masukkan Kompetensi :
            <select name="kode" required>
                <option value="k01">SIJA</option>
                <option value="k02">TKJ</option>
                <option value="k03">RPL</option>
                <option value="k04">DKV</option>
            </select>
            <br><br>

            Masukkan NIS:
            <input type="text" name="nis" required>
            <br><br>

            Masukkan Nama:
            <input type="text" name="nama" required>
            <br><br>

            Tahun Angkatan:
            <input type="number" name="tahun_angkatan" required>
            <br><br>

            Pilih Foto:
            <input type="file" name="fileToUpload" accept="image/*" required>
            <br><br>

            <input type="submit" name="submit" value="Submit">
        </form>
    </body>
</html>