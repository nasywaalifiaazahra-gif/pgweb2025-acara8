<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penduduk</title>
</head>
<body>
    <?php
        // Koneksi ke database
        $servername = "localhost";
        $username = "root";
        $password = ""; // kosongkan jika root tidak punya password
        $dbname = "pgweb8";

        // Membuat koneksi
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Periksa koneksi
        if ($conn->connect_error) {
            die("Koneksi gagal: " . $conn->connect_error);
        }
        $sql = "SELECT * FROM penduduk";
        $result = $conn->query($sql);

        echo "<a href='iput/index.html'>input</a>";

        if ($result->num_rows > 0) {
            echo "<h2>Data Penduduk</h2>";
            echo "<table border='1' cellspacing='0' cellpadding='5'>
                    <tr>
                        <th>id</th>
                        <th>Kecamatan</th>
                        <th>Longitude</th>
                        <th>Latitude</th>
                        <th>Luas</th>
                        <th>Jumlah Penduduk</th>
                    </tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row["id"]."</td>
                        <td>".$row["kecamatan"]."</td>
                        <td>".$row["longitude"]."</td>
                        <td>".$row["latitude"]."</td>
                        <td>".$row["luas"]."</td>
                        <td align='right'>".$row["jumlah_penduduk"]."</td>
                    </tr>";
            }
            echo "</table>";
        } else {
            echo "0 results";
        }

        $conn->close();
    ?>
</body>
</html>
