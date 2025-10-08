<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Teman</title>
</head>
<body>
    <h2>Daftar Teman Saya</h2>

    <?php
    $teman = [
        ["nama" => "Deta", "umur" => 17, "hobi" => "Berenang"],
        ["nama" => "Rian", "umur" => 16, "hobi" => "Membaca"],
        ["nama" => "Salsa", "umur" => 17, "hobi" => "Menyanyi"],
        ["nama" => "Fajar", "umur" => 18, "hobi" => "Sepak Bola"],
        ["nama" => "Nisa", "umur" => 16, "hobi" => "Menulis"]
    ];
    ?>

    <table border="1" cellpadding="8">
        <tr>
            <th>Nama</th>
            <th>Umur</th>
            <th>Hobi</th>
        </tr>
        <?php foreach ($teman as $t) { ?>
            <tr>
                <td><?= $t['nama']; ?></td>
                <td><?= $t['umur']; ?></td>
                <td><?= $t['hobi']; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
