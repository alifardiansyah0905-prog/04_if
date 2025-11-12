<!DOCTYPE html>
<html>
<head>
    <title>Hitung Gaji Karyawan Honorer</title>
</head>
<body>
    <h1>Hitung Gaji Karyawan Honorer</h1>

    <form method="post" action="">
        Masukkan jumlah jam kerja selama satu minggu: 
        <input type="text" name="jamKerja">
        <input type="submit" name="submit" value="Hitung Gaji">
    </form>

    <?php
    if (isset($_POST['jamKerja'])) {
        $jamKerja = $_POST['jamKerja'];

        // Validasi input
        if (is_numeric($jamKerja) && $jamKerja >= 0) {
            $upahNormal = 2000;
            $upahLembur = 3000;
            $jamNormal = 48;

            if ($jamKerja <= $jamNormal) {
                $gaji = $jamKerja * $upahNormal;
                echo "<p>Total jam kerja: $jamKerja jam</p>";
                echo "<p>Gaji total: Rp. " . number_format($gaji, 0, ',', '.') . "</p>";
            } else {
                $jamLembur = $jamKerja - $jamNormal;
                $gajiNormal = $jamNormal * $upahNormal;
                $gajiLembur = $jamLembur * $upahLembur;
                $gaji = $gajiNormal + $gajiLembur;

                echo "<p>Total jam kerja: $jamKerja jam</p>";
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