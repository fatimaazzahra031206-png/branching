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
            background-color: #f5f7fa;
        }
        h2, h3 {
            text-align: center;
        }
        table {
            width: 60%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid black;
            text-align: center;
            padding: 10px;
        }
        th {
            background-color: #f8c9c9ff;
        }
        form {
            text-align: center;
            margin-top: 30px;
        }
        input[type=number] {
            padding: 8px;
            width: 150px;
            border-radius: 5px;
            border: 1px solid #c7c5c5ff;
        }
        input[type=submit] {
            padding: 8px 15px;
            margin-left: 10px;
            background-color: #f5a7a4ff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type=submit]:hover {
            background-color: #f8cacaff;
        }
        .hasil {
            text-align: center;
            margin-top: 20px;
            font-size: 18px;
            padding: 10px;
            width: 40%;
            margin-left: auto;
            margin-right: auto;
            border-radius: 10px;
        }
        .A { background-color: #d4edda; color: #155724; }   /* Hijau */
        .B { background-color: #dbeafe; color: #1e40af; }   /* Biru */
        .C { background-color: #fff3cd; color: #856404; }   /* Kuning */
        .D { background-color: #f8d7da; color: #721c24; }   /* Merah muda */
        .E { background-color: #f5c6cb; color: #721c24; }   /* Merah */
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

    <form method="post">
        <h3>Masukkan Nilai Anda:</h3>
        <input type="number" name="nilai" step="0.01" min="0" max="100" required>
        <input type="submit" value="Konversi">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $angka = $_POST["nilai"];
        $kelasWarna = "";

        if ($angka >= 85 && $angka <= 100) {
            $huruf = "A (Amat Baik)";
            $bobot = 4.00;
            $kelasWarna = "A";
        } elseif ($angka >= 80 && $angka <= 84.99) {
            $huruf = "A-";
            $bobot = 3.70;
            $kelasWarna = "A";
        } elseif ($angka >= 75 && $angka <= 79.99) {
            $huruf = "B+";
            $bobot = 3.30;
            $kelasWarna = "B";
        } elseif ($angka >= 70 && $angka <= 74.99) {
            $huruf = "B (Baik)";
            $bobot = 3.00;
            $kelasWarna = "B";
        } elseif ($angka >= 65 && $angka <= 69.99) {
            $huruf = "B-";
            $bobot = 2.70;
            $kelasWarna = "B";
        } elseif ($angka >= 60 && $angka <= 64.99) {
            $huruf = "C+";
            $bobot = 2.30;
            $kelasWarna = "C";
        } elseif ($angka >= 55 && $angka <= 59.99) {
            $huruf = "C (Cukup)";
            $bobot = 2.00;
            $kelasWarna = "C";
        } elseif ($angka >= 40 && $angka <= 54.99) {
            $huruf = "D (Kurang)";
            $bobot = 1.00;
            $kelasWarna = "D";
        } elseif ($angka >= 0 && $angka <= 39.99) {
            $huruf = "E (Gagal)";
            $bobot = 0.00;
            $kelasWarna = "E";
        } else {
            $huruf = "Nilai tidak valid";
            $bobot = "-";
        }

        echo "<div class='hasil $kelasWarna'>";
        echo "<strong>Nilai Angka:</strong> $angka<br>";
        echo "<strong>Nilai Huruf:</strong> $huruf<br>";
        echo "<strong>Bobot Nilai:</strong> $bobot";
        echo "</div>";
    }
    ?>

</body>
</html>
