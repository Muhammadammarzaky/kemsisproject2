<?php
session_start();
include 'db.php';

$message = "";
$message_color = "red";

// BRUTE FORCE PROTECTION
$max_attempts = 3;
$block_duration = 60;

// BUFFER OVERFLOW
$max_username_length = 30;
$max_password_length = 30;

if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

if (!isset($_SESSION['blocked_until'])) {
    $_SESSION['blocked_until'] = 0;
}
//BRUTE FORCE 
function handle_failed_login($max_attempts, $block_duration)
{
    $_SESSION['login_attempts']++;
    $remaining_attempts = $max_attempts - $_SESSION['login_attempts'];

    if ($remaining_attempts <= 0) {
        $_SESSION['blocked_until'] = time() + $block_duration;
        return "Terlalu banyak percobaan login gagal. Silakan coba lagi dalam " . $block_duration . " detik.";
    }

    return "Sisa percobaan: " . $remaining_attempts;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $current_time = time();

    if ($_SESSION['blocked_until'] > $current_time) {
        $remaining_block_time = $_SESSION['blocked_until'] - $current_time;
        $message = "Terlalu banyak percobaan login gagal. Silakan coba lagi dalam " . $remaining_block_time . " detik.";
    } else {
        $_SESSION['blocked_until'] = 0;

        if ($_SESSION['login_attempts'] >= $max_attempts) {
            $_SESSION['login_attempts'] = 0;
        }
         // BUFFER OVERFLOW
        if (empty($username) || empty($password)) {
            $message = "Data tidak boleh kosong";
        } elseif (strlen($username) > $max_username_length || strlen($password) > $max_password_length) {
            $message = "Input terlalu panjang";
        } else {

            // SQL INJECTION PROTECTION
            $stmt = $conn->prepare("SELECT password FROM users WHERE username=?");
            $stmt->bind_param("s", $username);
            $stmt->execute();

            $stmt->bind_result($hash);

            if ($stmt->fetch()) {
                // SALT + HASH VERIFICATION
                if (password_verify($password, $hash)) {
                    $_SESSION['login_attempts'] = 0;
                    $_SESSION['blocked_until'] = 0;
                    $message_color = "green";

                    // XSS PROTECTION
                    $message = "Login berhasil! Selamat datang, " . htmlspecialchars($username);
                } else {
                    $message = "Password salah! " . handle_failed_login($max_attempts, $block_duration);
                }
            } else {
                $message = "Username tidak ditemukan! " . handle_failed_login($max_attempts, $block_duration);
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<?php
if (!empty($message)) {
    echo "<p style='color:" . $message_color . ";'>" . $message . "</p>";
}
?>

<form method="POST">
    Username: <input type="text" name="username" maxlength="30"><br><br>
    Password: <input type="password" name="password" maxlength="30"><br><br>
    <button type="submit">Login</button>
</form>

<a href="register.php">Belum punya akun? Register</a>

</body>
</html>
