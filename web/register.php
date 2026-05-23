<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Register</h2>

<form method="POST">
    Username: <input type="text" name="username" maxlength="30"><br><br>
    Password: <input type="password" name="password" maxlength="30"><br><br>
    <button type="submit">Daftar</button>
</form>

<br>
<a href="index.php">
    <button type="button">Menuju Login</button>
</a>

<?php
include 'db.php';

// BUFFER OVERFLOW
$max_username_length = 30;
$max_password_length = 30;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        echo "<p style='color:red;'>Data tidak boleh kosong</p>";
        exit;
    }

    if (strlen($username) > $max_username_length || strlen($password) > $max_password_length) {
        echo "<p style='color:red;'>Input terlalu panjang</p>";
        exit;
    }

    // SALT + HASH PASSWORD
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // SQL INJECTION PROTECTION
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hash);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Registrasi berhasil!</p>";
    } else {
        if ($conn->errno == 1062) {
            echo "<p style='color:red;'>Username sudah digunakan!</p>";
        } else {
            echo "<p style='color:red;'>Terjadi kesalahan!</p>";
        }
    }

    $stmt->close();
}
?>

</body>
</html>
