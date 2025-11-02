<?php
// Jalankan hanya jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form dengan pengecekan aman
    $kecamatan = $_POST['kecamatan'] ?? '';
    $longitude = $_POST['longitude'] ?? '';
    $latitude = $_POST['latitude'] ?? '';
    $luas = $_POST['luas'] ?? '';
    $jumlah_penduduk = $_POST['jumlah_penduduk'] ?? '';

    // Cek apakah semua kolom sudah diisi
    if ($kecamatan == "" || $longitude == "" || $latitude == "" || $luas == "" || $jumlah_penduduk == "") {
        die("Error: Semua kolom harus diisi. <br><a href='index.html'>Kembali ke form</a>");
    }

    // Koneksi ke database
    $servername = "localhost";
    $username = "root";
    $password = ""; // Sesuaikan dengan konfigurasi XAMPP kamu
    $dbname = "pgweb8"; // Pastikan database pgweb8 sudah dibuat

    // Membuat koneksi
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Cek koneksi
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    // Query insert data
    $sql = "INSERT INTO penduduk (kecamatan, longitude, latitude, luas, jumlah_penduduk)
            VALUES ('$kecamatan', $longitude, $latitude, $luas, $jumlah_penduduk)";

    if ($conn->query($sql) === TRUE) {
        echo "Data baru berhasil disimpan.<br><a href='index.html'>Kembali ke form</a>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
} else {
    // Jika file dibuka langsung tanpa submit form
    echo "Silakan isi form terlebih dahulu.<br><a href='index.html'>Kembali ke form</a>";
}
?>
