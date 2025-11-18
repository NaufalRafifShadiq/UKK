<?php
session_start();
require "database.php";

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($q);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        header("Location: index.php");
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
    body {
        background: linear-gradient(135deg, #4e73df, #224abe);
        font-family: Arial, sans-serif;
        padding: 20px;
    }

    h2 {
        text-align: center;
        color: white;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    form {
        background: #fff;
        width: 380px;
        margin: auto;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(0,0,0,0.25);
        animation: fadeIn 0.5s ease;
    }

    label {
        font-weight: bold;
        color: #333;
        font-size: 14px;
    }

    input {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #bbb;
        border-radius: 6px;
        font-size: 14px;
        transition: 0.2s;
    }

    input:focus {
        border-color: #4e73df;
        box-shadow: 0 0 5px rgba(78,115,223,0.4);
    }

    button {
        width: 100%;
        padding: 12px;
        background: #4e73df;
        border: none;
        margin-top: 15px;
        color: white;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.2s;
        font-weight: bold;
        letter-spacing: .5px;
    }

    button:hover {
        background: #2e59d9;
        transform: translateY(-1px);
    }

    p {
        text-align: center;
        margin-top: 15px;
        font-size: 14px;
        color: white;
    }

    p a {
        color: #ffdd57;
        font-weight: bold;
        text-decoration: none;
        transition: 0.2s;
    }

    p a:hover {
        text-decoration: underline;
    }

    .error {
        color: red;
        text-align: center;
        font-weight: bold;
        margin-bottom: 10px;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(10px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>

</head>
<body>
<h2>Login User</h2>

<form method="POST">
    <p class="error"><?= $error ?></p>
    
    <label>Username</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">Login</button>
</form>

<p>Belum punya akun? <a href="register.php">Register</a></p>

</body>
</html>
