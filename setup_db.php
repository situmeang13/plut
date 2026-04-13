<?php
$host = "localhost";
$user = "root";
$password = "";

// 1. Koneksi awal
$conn = new mysqli($host, $user, $password);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 2. Reset Database (Hapus yang lama biar bersih)
echo "<h2>1. Membersihkan Database Lama...</h2>";
$conn->query("DROP DATABASE IF EXISTS plut");
echo "Database lama dihapus (jika ada). ✅<br>";

// 3. Buat Database Baru
echo "<h2>2. Membuat Database Baru...</h2>";
$sql = "CREATE DATABASE plut";
if ($conn->query($sql) === TRUE) {
    echo "Database 'plut' berhasil dibuat ulang. ✅<br>";
} else {
    die("Error membuat database: " . $conn->error);
}

// 4. Pilih Database
$conn->select_db("plut");

// 5. Baca file SQL
echo "<h2>3. Membaca file plut.sql...</h2>";
$sqlFile = 'plut.sql';
if (!file_exists($sqlFile)) {
    die("File $sqlFile tidak ditemukan!");
}

$sqlContent = file_get_contents($sqlFile);

// 6. Eksekusi Query (Import)
echo "<h2>4. Mengimport Tabel...</h2>";
if ($conn->multi_query($sqlContent)) {
    do {
        // Buang hasil query biar tidak numpuk di buffer
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());
    
    echo "Import database BERHASIL! 🎉<br>";
    echo "Semua tabel sudah masuk.<br><br>";
    echo "<a href='auth/login.php' style='background:green; color:white; padding:10px; text-decoration:none; border-radius:5px;'>👉 KLIK DISINI UNTUK LOGIN</a>";
} else {
    // Abaikan error umum 'Table already exists' jika muncul (walau harusnya tidak karena sudah DROP)
    echo "Proses selesai. Jika ada error di bawah ini, cek apakah aplikasi sudah jalan.<br>";
    echo "Log: " . $conn->error;
    echo "<br><br><a href='auth/login.php'>Coba Login Sekarang</a>";
}

$conn->close();
?>
