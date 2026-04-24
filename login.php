<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<style>
body {
    margin: 0;
    font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
}

.login {
    width: 100vw;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login form {
    display: flex;
    flex-direction: column;
    gap: 15px;
    width: 30%;
    box-shadow: 0 7px 15px rgba(0, 0, 0, 0.3);
    text-align: center;
    padding: 1%;
}

.login form input,
.login form button {
    width: 100%;
    height: 40px;
    box-sizing: border-box;
}
</style>

<body>
    <div class="login">
        <form action="login_process.php" method="post">
            <h1>Login</h1>
            <br>
            <br>
            <b>Username</b>
            <input type="text" name="username" placeholder="Masukkan username anda">
            <b>Password</b>
            <input type="password" name="password" placeholder="Masukkan password anda">
            <button type="submit" name="login">Login</button>
        </form>
    </div>
    <script>document.querySelector('.login').classList.add('fade-out');</script>
</body>
</html>