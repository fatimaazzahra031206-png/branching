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
            background-color: #c0d8fcff;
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
            background-color: #e6e6e6;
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
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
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
        .hasil {
            width: 60%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .hasil th {
            background-color: #a7c7e7;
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
        <h3>Masukkan Data Anda:</h3>
        <label>Nama:</label><br>
        <input type="text" name="nama" placeholder="Nama lengkap" required><br><br>
        <label>Nilai:</label><br>
        <input type="number" name="nilai" step="0.01" min="0" max="100" required><br><br>
        <input type="submit" value="Konversi Nilai">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = htmlspecialchars($_POST["nama"]);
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

        echo "<table class='hasil $kelasWarna'>";
        echo "<tr><th>Nama</th><th>Nilai Angka</th><th>Nilai Huruf</th><th>Bobot</th></tr>";
        echo "<tr><td>$nama</td><td>$angka</td><td>$huruf</td><td>$bobot</td></tr>";
        echo "</table>";
        
    }
    ?>

</body>
</html>
