<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Penjualan Tiket Bioskop</title>
</head>
<body>
    <h2>Petugas Penjualan Tiket Bioskop</h2>
    <form action="proses_login.php" method="POST">
        <label>Username</label><br>
        <input type="text" name="username" required autofocus>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>