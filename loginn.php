<?php
session_start();
require 'db.php';
if(isset($_POST['login'])){
    $username=$_POST['username'];
    $password=$_POST['password'];
    $sql="SELECT * FROM users WHERE username=? AND password=?";
    $stmt=$pdo->prepare($sql);
    $stmt->execute([$username, $password]);

    if($stmt->rowCount()==1){
        $_SESSION['user']=$username;
        header("Location: index.html");
        exit();
    }
    else{
      echo "<script>alert('Invalid username or password'); window.location.href='login.html';</script>";

    }
}
?>

