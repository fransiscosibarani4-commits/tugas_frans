
<?php
session_start();

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Login contoh
    if ($username == "admin" && $password == "admin123") {
        $_SESSION['login'] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Fransisco</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #d3d3d3;
}

.header {
    height: 350px;
    background: #009688;
    text-align: center;
    padding-top: 35px;
}

.header h1 {
    color: white;
    font-size: 55px;
    font-family: Georgia, serif;
    font-style: italic;
    margin: 0;
}

.login-box {
    background: white;
    width: 80%;
    max-width: 650px;
    margin: -210px auto 40px;
    padding: 60px;
    position: relative;
    box-shadow: 0 3px 15px rgba(0,0,0,0.15);
}

.login-title {
    text-align: center;
    font-size: 35px;
    margin-bottom: 45px;
    color: #222;
}

hr {
    border: 0;
    border-top: 1px solid #ddd;
    margin-bottom: 45px;
}

label {
    display: block;
    color: #777;
    font-size: 17px;
    font-weight: bold;
    margin-bottom: 12px;
}

input {
    width: 100%;
    padding: 17px;
    margin-bottom: 30px;
    background: #ffffb8;
    border: 2px solid #ccc;
    border-radius: 5px;
    font-size: 17px;
    outline: none;
}

input:focus {
    border-color: #009688;
}

button {
    width: 100%;
    padding: 17px;
    background: #009688;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #00796b;
}

.error {
    color: red;
    text-align: center;
    margin-bottom: 20px;
}

@media(max-width:600px) {
    .login-box {
        width: 90%;
        padding: 30px;
    }

    .header h1 {
        font-size: 42px;
    }
}
</style>
</head>

<body>

<div class="header">
    <h1>Fransisco</h1>
</div>

<div class="login-box">

    <?php if (!isset($_SESSION['login'])) { ?>

    <div class="login-title">
        👤 LOGIN
    </div>

    <hr>

    <?php if ($error != "") { ?>
        <div class="error">
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <label>USERNAME</label>
        <input type="text" name="username"
        placeholder="Masukkan Username" required>

        <label>PASSWORD</label>
        <input type="password" name="password"
        placeholder="Masukkan Password" required>

        <button type="submit" name="login">
            ➜ LOGIN
        </button>

    </form>

    <?php } else { ?>

    <div class="login-title">
        LOGIN BERHASIL
    </div>

    <hr>

    <h2 style="text-align:center;">
        Selamat Datang, Fransisco!
    </h2>

    <a href="?logout=true" style="text-decoration:none;">
        <button type="button">LOGOUT</button>
    </a>

    <?php } ?>

</div>

</body>
</html>
