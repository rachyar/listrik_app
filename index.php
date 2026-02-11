<!DOCTYPE html>
<html>
<head>
    <title>Login E-PowerPay</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="login-box">
        <h2 style="text-align:center; color:#2c3e50;">E-PowerPay Login</h2>
        <?php if(isset($_GET['pesan'])): ?>
            <p style="color:red; text-align:center;"><?php echo htmlspecialchars($_GET['pesan']); ?></p>
        <?php endif; ?>

        <form action="cek_login.php" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Masukkan Username">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Masukkan Password">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">LOGIN</button>
        </form>
    </div>
</body>
</html>