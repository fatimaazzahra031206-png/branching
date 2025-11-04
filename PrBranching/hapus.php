<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Konversi Nilai</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f9f9f9;
        }
        h2 {
            text-align: center;
        }
        table {
            width: 50%;
            margin: 10px auto;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 2px solid black;
            text-align: center;
            padding: 15px;
        }
        th {
            background-color: #fdb0b0ff;
        }
    </style>
</head>
<body>

    <h2>Tabel Konversi Nilai</h2>

    <table>
        <tr>
            <th>ANGKA</th>
            <th>BOBOT</th>
            <th>HURUF</th>
        </tr>
        <tr>
            <td>85,00 - 100,00</td>
            <td>4,00</td>
            <td>A (Amat Baik)</td>
        </tr>
        <tr>
            <td>80,00 - 84,99</td>
            <td>3,70</td>
            <td>A-</td>
        </tr>
        <tr>
            <td>75,00 - 79,99</td>
            <td>3,30</td>
            <td>B+</td>
        </tr>
        <tr>
            <td>70,00 - 74,99</td>
            <td>3,00</td>
            <td>B (Baik)</td>
        </tr>
        <tr>
            <td>65,00 - 69,99</td>
            <td>2,70</td>
            <td>B-</td>
        </tr>
        <tr>
            <td>60,00 - 64,99</td>
            <td>2,30</td>
            <td>C+</td>
        </tr>
        <tr>
            <td>55,00 - 59,99</td>
            <td>2,00</td>
            <td>C (Cukup)</td>
        </tr>
        <tr>
            <td>40,00 - 54,99</td>
            <td>1,00</td>
            <td>D (Kurang)</td>
        </tr>
        <tr>
            <td>0,00 - 39,99</td>
            <td>0,00</td>
            <td>E (Gagal)</td>
        </tr>
    </table>

</body>
</html>






<?php
session_start(); // menyimpan data antar submit

// Fungsi konversi nilai ke huruf dan bobot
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

// Jika tombol tambah ditekan
if (isset($_POST["tambah"])) {
    $nama = htmlspecialchars($_POST["nama"]);
    $nilai = $_POST["nilai"];
    list($huruf, $bobot) = konversiNilai($nilai);

    $_SESSION["data"][] = [
        "nama" => $nama,
        "nilai" => $nilai,
        "huruf" => $huruf,
        "bobot" => $bobot
    ];
}

// Jika tombol hapus ditekan
if (isset($_POST["hapus"])) {
    unset($_SESSION["data"]); // hapus semua data
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Konversi Nilai</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #b3d9ff;
        }
        h2, h3 {
            text-align: center;
        }
        table {
            width: 70%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 1px solid black;
            text-align: center;
            padding: 10px;
        }
        th {
            background-color: #a7c7e7;
            color: darkgreen;
        }
        tr:nth-child(even) {
            background-color: #d6f5d6;
        }
        form {
            text-align: center;
            margin-top: 30px;
            background: white;
            width: 50%;
            margin-left: auto;
            margin-right: auto;
            padding: 20px;
            border-radius: 10px;
        }
        input[type=text], input[type=number] {
            padding: 8px;
            width: 200px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type=submit], button {
            padding: 8px 15px;
            margin: 5px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type=submit]:hover, button:hover {
            background-color: #45a049;
        }
        .hapus {
            background-color: #e74c3c;
        }
        .hapus:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

<h2>Tabel Konversi Nilai</h2>

<form method="post">
    <h3>Masukkan Data Anda:</h3>
    <label>Nama:</label><br>
    <input type="text" name="nama" placeholder="Nama lengkap" required><br><br>
    <label>Nilai:</label><br>
    <input type="number" name="nilai" step="0.01" min="0" max="100" required><br><br>
    <input type="submit" name="tambah" value="Tambah Nilai">
</form>

<?php if (!empty($_SESSION["data"])): ?>
    <table>
        <tr>
            <th>Nama</th>
            <th>Nilai Angka</th>
            <th>Nilai Huruf</th>
            <th>Bobot</th>
        </tr>
        <?php foreach ($_SESSION["data"] as $row): ?>
            <tr>
                <td><?= $row["nama"] ?></td>
                <td><?= $row["nilai"] ?></td>
                <td><?= $row["huruf"] ?></td>
                <td><?= $row["bobot"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <form method="post" style="text-align:center;">
        <button type="submit" name="hapus" class="hapus">Hapus Semua Data</button>
    </form>
<?php endif; ?>

</body>
</html>
