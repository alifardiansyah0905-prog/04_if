<!DOCTYPE html>
<html>
<head>
    <title>Cek Tahun Kabisat</title>
</head>
<body>
    <h1>Cek Tahun Kabisat</h1>

    <form method="post" action="">
        Masukkan tahun: <input type="text" name="tahun">
        <input type="submit" name="submit" value="Cek">
    </form>

    <?php
    if (isset($_POST['tahun'])) {
        $tahun = $_POST['tahun'];

        // Validasi input: pastikan angka
        if (is_numeric($tahun)) {
            // Logika tahun kabisat
            if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
                echo "<p>Tahun $tahun adalah <strong>tahun kabisat</strong>.</p>";
            } else {
                echo "<p>Tahun $tahun <strong>bukan tahun kabisat</strong>.</p>";
            }
        } else {
            echo "<p style='color:red;'>Input harus berupa angka tahun yang valid.</p>";
        }
    }
    ?>
</body>
</html>