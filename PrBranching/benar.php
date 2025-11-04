<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Konversi Nilai</title>
    <style>
        body {
            background-color: #e5c5f8ff;
            font-family: Arial, sans-serif;
            text-align: center;
        }
        h2 {
            color: #003366;
        }
        table {
            width: 60%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: white;
        }
        th, td {
            border: 1px solid #000;
            padding: 10px;
        }
        th {
            background-color: #cd9af0ff;
            color: #7449a7ff;
        }
        tr:nth-child(even) {
            background-color: #e6ddffff;
        }
        tr:nth-child(odd) {
            background-color: #e6ddffff;
        }
        form {
            background-color: #e6ddffff ;
            width: 40%;
            margin: 20px auto;
            padding: 20px;
            border-radius: 10px;
        }
        input {
            width: 90%;
            padding: 8px;
            margin: 5px 0;
        }
        button {
            background-color: #9c7bf8ff;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #b392c2ff;
        }
    </style>
</head>
<body>

    <h2>Masukkan Data Anda</h2>
    <form method="post">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br>
        <label>Nilai:</label><br>
        <input type="number" name="nilai" min="0" max="100" step="0.01" required><br>
        <button type="submit" name="submit">Tambah Nilai</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $nama = $_POST['nama'];
        $nilai = $_POST['nilai'];

        if ($nilai >= 85) { $huruf = "A (Amat Baik)"; $bobot = 4.00; }
        elseif ($nilai >= 80) { $huruf = "A-"; $bobot = 3.70; }
        elseif ($nilai >= 75) { $huruf = "B+"; $bobot = 3.30; }
        elseif ($nilai >= 70) { $huruf = "B (Baik)"; $bobot = 3.00; }
        elseif ($nilai >= 65) { $huruf = "B-"; $bobot = 2.70; }
        elseif ($nilai >= 60) { $huruf = "C+"; $bobot = 2.30; }
        elseif ($nilai >= 55) { $huruf = "C (Cukup)"; $bobot = 2.00; }
        elseif ($nilai >= 40) { $huruf = "D (Kurang)"; $bobot = 1.00; }
        else { $huruf = "E (Gagal)"; $bobot = 0.00; }

        echo "
        <h2>Hasil Konversi Nilai</h2>
        <table>
            <tr>
                <th>Nama</th>
                <th>Nilai Angka</th>
                <th>Nilai Huruf</th>
                <th>Bobot</th>
            </tr>
            <tr>
                <td>$nama</td>
                <td>$nilai</td>
                <td>$huruf</td>
                <td>$bobot</td>
            </tr>
        </table>
        ";
    }
    ?>

    <h2>Tabel Acuan Konversi Nilai</h2>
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
    

</body>
</html>
