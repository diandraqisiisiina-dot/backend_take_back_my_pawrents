<?php
// 1. Koneksi ke database
$conn = new mysqli("localhost", "root", "", "pawrents");

if ($conn->connect_error) {
    die("Koneksi gagal");
}

// 2. Tangkap apa yang diketik player di Unity
$user = trim($_POST['username'] ?? '');
$pass = trim($_POST['password'] ?? '');

// Amankan input dari hacker (SQL Injection)
$user = $conn->real_escape_string($user);

// 3. QUERY DINAMIS (Menggunakan variabel $user, otomatis berubah sesuai ketikan di Unity)
$sql = "SELECT * FROM user WHERE username = '$user'";
$result = $conn->query($sql);

// 4. Cek hasil ke database
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // 5. Cocokin password-nya
    if ($row['password'] == $pass) {
        // Jika sukses, kirim SUCCESS_LOGIN:[ID_USER] ke Unity
        echo "SUCCESS_LOGIN:" . $row['id'];
    } else {
        echo "WRONG_PASSWORD";
    }
} else {
    echo "USER_NOT_FOUND";
}

$conn->close();
?>