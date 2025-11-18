<?php
require "database.php";

$msg = "";

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "Username sudah dipakai!";
    } else {
        mysqli_query($conn, "INSERT INTO users(username, password, role) VALUES('$username','$password','user')");
        $msg = "Registrasi berhasil! Silakan login.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<style>
    body {
        background: linear-gradient(135deg, #008cff, #00c6ff);
        font-family: Arial, sans-serif;
        padding-top: 60px;
        color: #333;
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: white;
        font-size: 30px;
        font-weight: bold;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    form {
        width: 400px;
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        animation: fadeIn 0.4s ease;
    }

    label {
        font-weight: bold;
        display: block;
        margin-bottom: 6px;
        margin-top: 10px;
    }

    input {
        width: 100%;
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        margin-bottom: 10px;
        font-size: 14px;
        transition: 0.3s;
    }

    input:focus {
        border-color: #007bff;
        box-shadow: 0 0 6px rgba(0,123,255,0.5);
    }

    button {
        width: 100%;
        padding: 12px;
        background: #007bff;
        border: none;
        border-radius: 6px;
        color: white;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 10px;
    }

    button:hover {
        background: #0056b3;
        transform: translateY(-2px);
    }

    p {
        text-align: center;
        margin-top: 15px;
        color: white;
        font-size: 14px;
    }

    p a {
        color: #ffeb3b;
        font-weight: bold;
        text-decoration: none;
    }

    p a:hover {
        text-decoration: underline;
    }

    .msg-success {
        color: green;
        text-align: center;
        font-weight: bold;
        margin-bottom: 10px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

</head>
<body>

<h2>Register User</h2>

<p class="msg-success"><?= $msg ?></p>

<form method="POST">
    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit" name="register">Register</button>
</form>

<p><a href="login.php">Kembali ke Login</a></p>

</body>
</html>
