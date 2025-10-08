<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung BMI</title>
</head>
<body>
    <h2>Kalkulator BMI (Body Mass Index)</h2>
    <form method="post">
        Berat Badan (kg): <input type="number" name="berat" step="0.1" required><br><br>
        Tinggi Badan (cm): <input type="number" name="tinggi" step="0.1" required><br><br>
        <button type="submit" name="hitung">Hitung BMI</button>
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $berat = $_POST['berat'];
        $tinggi = $_POST['tinggi'] / 100; // ubah ke meter
        $bmi = $berat / ($tinggi * $tinggi);

        echo "<h3>Hasil BMI kamu: " . number_format($bmi, 2) . "</h3>";

        if ($bmi < 18.5) {
            echo "Kamu termasuk <b>Kurus</b>.";
        } elseif ($bmi < 25) {
            echo "Kamu termasuk <b>Normal</b>.";
        } elseif ($bmi < 30) {
            echo "Kamu termasuk <b>Gemuk</b>.";
        } else {
            echo "Kamu termasuk <b>Obesitas</b>.";
        }
    }
    ?>
</body>
</html>
