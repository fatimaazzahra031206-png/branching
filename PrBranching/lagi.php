<?php
session_start(); // supaya data tidak hilang saat reload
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
            background-color: #ffb8b8ff;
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
        input[type=submit] {
            padding: 8px 15px;
            margin-left: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type=submit]:hover {
            background-color: #45a049;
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
    <input type="submit" value="Tambah Nilai">
</form>

<?php
// Fungsi konversi nilai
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

// Jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST["nama"]);
    $nilai = $_POST["nilai"];
    list($huruf, $bobot) = konversiNilai($nilai);

    // Simpan ke session
    $_SESSION["data"][] = [
        "nama" => $nama,
        "nilai" => $nilai,
        "huruf" => $huruf,
        "bobot" => $bobot
    ];
}

// Jika ada data di session, tampilkan tabel
if (!empty($_SESSION["data"])) {
    echo "<table>";
    echo "<tr><th>Nama</th><th>Nilai Angka</th><th>Nilai Huruf</th><th>Bobot</th></tr>";

    foreach ($_SESSION["data"] as $row) {
        echo "<tr>
                <td>{$row['nama']}</td>
                <td>{$row['nilai']}</td>
                <td>{$row['huruf']}</td>
                <td>{$row['bobot']}</td>
            </tr>";
    }

    echo "</table>";
}
?>

</body>
</html>
