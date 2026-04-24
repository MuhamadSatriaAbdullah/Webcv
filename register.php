<?php
include "web-system.php";

if(isset($_POST['register'])){
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $status = mysqli_real_escape_string($con, 'Admin');

    mysqli_query($con, "INSERT INTO user (username, password, status)
    VALUES ('$username', '$password', '$status')");

    echo "Register berhasil";
    echo "<script>document.location.href='back-end.php'</script>";
}

?>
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

.register {
    width: 100vw;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.register form {
    display: flex;
    flex-direction: column;
    gap: 15px;
    width: 30%;
    box-shadow: 0 7px 15px rgba(0, 0, 0, 0.3);
    text-align: center;
    padding: 1%;
}

.register form input,
.register form button {
    width: 100%;
    height: 40px;
    box-sizing: border-box;
}
</style>

<body>
    <div class="register">
        <form method="post">
            <h1>Register</h1>
            <br>
            <br>
            <b>Username</b>
            <input type="text" name="username" placeholder="Masukkan username anda" required>
            <b>Password</b>
            <input type="password" name="password" placeholder="Masukkan password anda" required>
            <button type="submit" name="register">register</button>
        </form>
    </div>
</body>
</html>