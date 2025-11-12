<!DOCTYPE html>
<html>
<head>
    <title>Hitung Gaji Karyawan Berdasarkan Golongan</title>
</head>
<body>
    <h1>Hitung Gaji Karyawan Honorer</h1>

    <form method="post" action="">
        <label>Masukkan jumlah jam kerja selama seminggu:</label>
        <input type="text" name="jamKerja"><br><br>

        <label>Pilih golongan karyawan:</label>
        <select name="golongan">
            <option value="A">Golongan A (Rp. 4.000/jam)</option>
            <option value="B">Golongan B (Rp. 5.000/jam)</option>
            <option value="C">Golongan C (Rp. 6.000/jam)</option>
            <option value="D">Golongan D (Rp. 7.500/jam)</option>
        </select><br><br>

        <input type="submit" name="submit" value="Hitung Gaji">
    </form>

    <?php
    if (isset($_POST['jamKerja']) && isset($_POST['golongan'])) {
        $jamKerja = $_POST['jamKerja'];
        $golongan = $_POST['golongan'];

        if (is_numeric($jamKerja) && $jamKerja >= 0) {
            // Tentukan upah per jam berdasarkan golongan
            switch ($golongan) {
                case 'A': $upahPerJam = 4000; break;
                case 'B': $upahPerJam = 5000; break;
                case 'C': $upahPerJam = 6000; break;
                case 'D': $upahPerJam = 7500; break;
                default: $upahPerJam = 0;
            }

            $jamNormal = 48;
            $upahLembur = 3000;

            if ($jamKerja <= $jamNormal) {
                $gaji = $jamKerja * $upahPerJam;
                echo "<p>Total jam kerja: $jamKerja jam</p>";
                echo "<p>Golongan: $golongan</p>";
                echo "<p>Gaji total: Rp. " . number_format($gaji, 0, ',', '.') . "</p>";
            } else {
                $jamLembur = $jamKerja - $jamNormal;
                $gajiNormal = $jamNormal * $upahPerJam;
                $gajiLembur = $jamLembur * $upahLembur;
                $gaji = $gajiNormal + $gajiLembur;

                echo "<p>Total jam kerja: $jamKerja jam</p>";
                echo "<p>Golongan: $golongan</p>";
                echo "<p>Jam normal: $jamNormal jam</p>";
                echo "<p>Jam lembur: $jamLembur jam</p>";
                echo "<p>Gaji normal: Rp. " . number_format($gajiNormal, 0, ',', '.') . "</p>";
                echo "<p>Gaji lembur: Rp. " . number_format($gajiLembur, 0, ',', '.') . "</p>";
                echo "<p><strong>Gaji total: Rp. " . number_format($gaji, 0, ',', '.') . "</strong></p>";
            }
        } else {
            echo "<p style='color:red;'>Masukkan jumlah jam kerja yang valid (angka positif).</p>";
        }
    }
    ?>
</body>
</html>