<?php
// 1. Panggil koneksi dari folder api
include 'api/koneksi.php'; 

// 2. Tangkap input dari Unity
$user = trim($_POST['username'] ?? '');
$pass = trim($_POST['password'] ?? '');

// Amankan dari SQL Injection (Gunakan variabel $conn yang ada di dalam koneksi.php)
$user = $conn->real_escape_string($user);
$pass = $conn->real_escape_string($pass);

if (empty($user) || empty($pass)) {
    echo "EMPTY_FIELDS";
    exit();
}

// 3. Cek apakah username sudah ada
$check_sql = "SELECT * FROM user WHERE username = '$user'";
$check_result = $conn->query($check_sql);

if ($check_result && $check_result->num_rows > 0) {
    echo "USERNAME_ALREADY_TAKEN";
} else {
    // 4. Masukin data baru
    $insert_sql = "INSERT INTO user (username, password) VALUES ('$user', '$pass')";
    
    if ($conn->query($insert_sql) === TRUE) {
        echo "REGISTER_SUCCESS";
    } else {
        echo "REGISTER_FAILED";
    }
}

$conn->close();
?>