<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Bilangan Prima</title>
</head>
<body>
    <h2>Program Mengecek Bilangan Prima</h2>
    <form method="post">
        Masukkan Angka: <input type="number" name="angka" required><br><br>
        <button type="submit" name="cek">Cek</button>
    </form>

    <?php
    function isPrima($n) {
        if ($n <= 1) return false;
        for ($i = 2; $i <= sqrt($n); $i++) {
            if ($n % $i == 0) return false;
        }
        return true;
    }

    if (isset($_POST['cek'])) {
        $angka = $_POST['angka'];
        if (isPrima($angka)) {
            echo "<h3>$angka adalah bilangan prima ✅</h3>";
        } else {
            echo "<h3>$angka bukan bilangan prima ❌</h3>";
        }
    }
    ?>
</body>
</html>
