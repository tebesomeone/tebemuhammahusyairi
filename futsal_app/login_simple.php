<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Jika sudah login, langsung ke dashboard
if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: pages/dashboard.php");
    exit();
}

include 'config/database.php';

$error = '';
$success = false;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['logged_in'] = true;
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['level'] = $user['level'];
        
        echo "<div style='background:green; color:white; padding:10px;'>✅ Login BERHASIL! Redirecting...</div>";
        echo "<meta http-equiv='refresh' content='2;url=pages/dashboard.php'>";
        $success = true;
    } else {
        $error = "❌ Username atau password SALAH!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Test</title>
</head>
<body>
    <h2>Login Aplikasi Futsal (Test Version)</h2>
    
    <?php if($error): ?>
        <div style="background:red; color:white; padding:10px;"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div>
            <label>Username:</label>
            <input type="text" name="username" value="admin" required>
        </div>
        <div>
            <label>Password:</label>
            <input type="password" name="password" value="admin123" required>
        </div>
        <button type="submit">Login</button>
    </form>
    
    <hr>
    <p><strong>Petunjuk:</strong></p>
    <ul>
        <li>Login dengan: admin / admin123</li>
        <li>Setelah login, akan redirect ke pages/dashboard.php</li>
        <li>Jika redirect gagal, berarti file dashboard.php tidak ada di folder pages</li>
    </ul>
</body>
</html>