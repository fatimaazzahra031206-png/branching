<?php
session_start();

// Fungsi konversi nilai ke huruf & bobot
function konversiNilai($angka) {
    if ($angka >= 85 && $angka <= 100) return ["A (Amat Baik)", 4.00];
    elseif ($angka >= 80 && $angka <= 84.99) return ["A-", 3.70];
    elseif ($angka >= 75 && $angka <= 79.99) return ["B+", 3.30];
    elseif ($angka >= 70 && $angka <= 74.99) return ["B (Baik)", 3.00];
    elseif ($angka >= 65 && $angka <= 69.99) return ["B-", 2.70];
    elseif ($angka >= 60 && $angka <= 64.99) return ["C+", 2.30];
    elseif ($angka >= 55 && $angka <= 59.99) return ["C (Cukup)", 2.00];
    elseif ($angka >= 40 && $angka <= 54.99) return ["D (Kurang)", 1.00];
    elseif ($angka >= 0 && $angka <= 39.99) return ["E (Gagal)", 0.00];
    else return ["Tidak Valid", "-"];
}

// Simpan ke session
if (isset($_POST["submit"])) {
    $nama = htmlspecialchars($_POST["nama"]);
    $nilai = $_POST["nilai"];
    list($huruf, $bobot) = konversiNilai($nilai);

    $_SESSION["hasil_list"][] = [
        "nama" => $nama,
        "nilai" => $nilai,
        "huruf" => $huruf,
        "bobot" => $bobot
    ];
}

// Hapus semua data
if (isset($_POST["hapus_all"])) {
    unset($_SESSION["hasil_list"]);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Konversi Nilai</title>
<style>
    body {
        background-color: #e5ccf5;
        font-family: Arial, sans-serif;
        text-align: center;
    }
    h2, h3 {
        color: #2c2c54;
        margin-bottom: 10px;
    }
    .container {
        width: 80%;
        margin: 0 auto;
        max-width: 900px;
    }
    form {
        background: #d5caf5ff ;
        width: 70%;
        margin: 30px auto;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 8px rgba(0,0,0,0.15);
    }
    label {
        font-weight: bold;
    }
    input[type=text], input[type=number] {
        width: 90%;
        padding: 8px;
        margin: 10px 0;
        border: 1px solid #aaa;
        border-radius: 5px;
        text-align: center;
    }
    input[type=submit], button {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        background-color: #c069faff;
        color: white;
        cursor: pointer;
        font-weight: bold;
    }
    input[type=submit]:hover, button:hover {
        background-color: #dfbaeeff ;
    }
    .hapus-all {
        background-color: #c069faff;
    }
    .hapus-all:hover {
        background-color: #dfbaeeff;
    }
    table {
        width: 80%;
        margin: 25px auto;
        border-collapse: collapse;
        background: #e6ddffff ;
        box-shadow: 0 0 10px rgba(0,0,0,0.15);
    }
    th, td {
        border: 1px solid #555;
        padding: 10px;
        text-align: center;
    }
    th {
        background-color:  #d5caf5ff;
        color: #03396c;
    }
    tr:nth-child(even) {
        background-color: #e6ddffff;
    }
</style>
</head>
<body>

<div class="container">
    <h2>Form Input Nilai</h2>
    <form method="post">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br>
        <label>Nilai:</label><br>
        <input type="number" name="nilai" step="0.01" min="0" max="100" required><br>
        <input type="submit" name="submit" value="Tambahkan">
    </form>

    <?php if (!empty($_SESSION["hasil_list"])): ?>
        <h3>Hasil Konversi Nilai</h3>
        <table>
            <tr>
                <th>Nama</th>
                <th>Nilai Angka</th>
                <th>Nilai Huruf</th>
                <th>Bobot</th>
            </tr>
            <?php foreach ($_SESSION["hasil_list"] as $row): ?>
                <tr>
                    <td><?= $row["nama"] ?></td>
                    <td><?= $row["nilai"] ?></td>
                    <td><?= $row["huruf"] ?></td>
                    <td><?= $row["bobot"] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <form method="post">
            <button type="submit" name="hapus_all" class="hapus-all">Hapus Semua Data</button>
        </form>
    <?php endif; ?>

    <h3>Tabel Acuan Konversi Nilai</h3>
    <table>
        <tr><th>ANGKA</th><th>BOBOT</th><th>HURUF</th></tr>
        <tr><td>85,00 - 100,00</td><td>4,00</td><td>A (Amat Baik)</td></tr>
        <tr><td>80,00 - 84,99</td><td>3,70</td><td>A-</td></tr>
        <tr><td>75,00 - 79,99</td><td>3,30</td><td>B+</td></tr>
        <tr><td>70,00 - 74,99</td><td>3,00</td><td>B (Baik)</td></tr>
        <tr><td>65,00 - 69,99</td><td>2,70</td><td>B-</td></tr>
        <tr><td>60,00 - 64,99</td><td>2,30</td><td>C+</td></tr>
        <tr><td>55,00 - 59,99</td><td>2,00</td><td>C (Cukup)</td></tr>
        <tr><td>40,00 - 54,99</td><td>1,00</td><td>D (Kurang)</td></tr>
        <tr><td>0,00 - 39,99</td><td>0,00</td><td>E (Gagal)</td></tr>
    </table>
</div>

</body>
</html>
