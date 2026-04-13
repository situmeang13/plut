<?php
$host = "localhost";
$user = "root";
$password = "";

// Coba koneksi tanpa memilih database dulu
$conn = new mysqli($host, $user, $password);

if ($conn->connect_error) {
    die("<h2>Koneksi Gagal!</h2><p>Error: " . $conn->connect_error . "</p>");
}

echo "<h2>Koneksi ke MySQL Berhasil!</h2>";
echo "<p>Connected to " . $conn->host_info . "</p>";

echo "<h3>Daftar Database yang Ditemukan:</h3>";
$result = $conn->query("SHOW DATABASES");
if ($result) {
    echo "<ul>";
    while ($row = $result->fetch_array()) {
        echo "<li>" . $row[0] . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p>Gagal mengambil daftar database: " . $conn->error . "</p>";
}

// Cek spesifik database 'plut'
$db_selected = $conn->select_db("plut");
if ($db_selected) {
    echo "<h3 style='color:green'>Database 'plut' DITEMUKAN! ✅</h3>";
} else {
    echo "<h3 style='color:red'>Database 'plut' TIDAK DITEMUKAN! ❌</h3>";
    echo "<p>Pastikan Anda sudah membuat database dengan nama <strong>plut</strong> persis (huruf kecil semua) di Laragon/HeidiSQL.</p>";
}
?>
