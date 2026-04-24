<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'web-system.php';

if(isset($_POST['username']) && isset($_POST['password'])){

    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($con, "SELECT * FROM user WHERE username='$username'");

    if(!$query){
        die("Query error: " . mysqli_error($con));
    }

    $data = mysqli_fetch_assoc($query);

    if($data){
        if(password_verify($password, $data['password'])){
            $_SESSION['login'] = true;
            $_SESSION['user'] = $data['username'];
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['status'] = $data['status'];
            if($data['status'] == 'Admin'){
                $_SESSION['Admin'] = true;
            } else {
                $_SESSION['Admin'] == false;
            }

            header("Location: back-end.php");
            exit;
        } else {
            echo "Password salah";
            header("Location: back-end.php");
            }
            } else {
            echo "User tidak ditemukan";
            header("Location: back-end.php");
            }
            
            } else {
    header("Location: back-end.php");
    echo "Data tidak lengkap";
}
?>