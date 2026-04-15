<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Register Akun</h2>

<form action="proses_register.php" method="POST">

Email:
<br>
<input type="email" name="email" required>
<br><br>

Password:
<br>
<input type="password" name="password" required>
<br><br>

Role:
<br>
<select name="role">
    <option value="pelanggan">Pelanggan</option>
    <option value="mekanik">Mekanik</option>
</select>

<br><br>

<button type="submit">Register</button>

</form>

<br>

Sudah punya akun?
<a href="login.php">Login disini</a>

</body>
</html>