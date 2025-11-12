<!DOCTYPE html>
<html>
<head>
    <title>Jumlah Hari dalam Bulan</title>
</head>
<body>
<h1>Jumlah Hari dalam Bulan</h1>

<?php
$bulan = date("n"); // Mengambil bulan saat ini (1–12)

switch ($bulan) {
    case 1:  // Januari
    case 3:  // Maret
    case 5:  // Mei
    case 7:  // Juli
    case 8:  // Agustus
    case 10: // Oktober
    case 12: // Desember
        $jumlahHari = 31;
        break;
    case 4:  // April
    case 6:  // Juni
    case 9:  // September
    case 11: // November
        $jumlahHari = 30;
        break;
    case 2:  // Februari
        // Cek tahun kabisat
        $tahun = date("Y");
        if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
            $jumlahHari = 29;
        } else {
            $jumlahHari = 28;
        }
        break;
    default:
        $jumlahHari = "Tidak diketahui";
}

echo "<p>Bulan saat ini adalah bulan ke-$bulan.</p>";
echo "<p>Jumlah hari dalam bulan ini adalah: <strong>$jumlahHari hari</strong></p>";
?>
</body>
</html>