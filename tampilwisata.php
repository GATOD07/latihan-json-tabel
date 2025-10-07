<?php
function curl($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec($ch);
    curl_close($ch);
    return $output;
}

// Ambil data dari getwisata.php
$send = curl("http://localhost/rekayasaweb/getwisata.php");
$data = json_decode($send, true);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Wisata</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h2 {
            text-align: center;
        }
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 30px auto;
        }
        th, td {
            border: 1px solid #000;
            text-align: center;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>DAFTAR WISATA</h2>

<table>
    <tr>
        <th>KOTA</th>
        <th>LANDMARK</th>
        <th>TARIF</th>
    </tr>

    <?php
    foreach ($data as $row) {
        // Ubah 0 menjadi "GRATIS"
        $tarif = ($row['tarif'] == 0) ? 'GRATIS' : $row['tarif'];

        echo "<tr>";
        echo "<td>{$row['kota']}</td>";
        echo "<td>{$row['landmark']}</td>";
        echo "<td>{$tarif}</td>";
        echo "</tr>";
    }
    ?>
</table>

</body>
</html>
