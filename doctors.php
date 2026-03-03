<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.html");
    exit();
}

if(isset($_POST['add_doctor'])){
    $name= $_POST['dname'];
    $specialization= $_POST['dspec'];
    $sql = "INSERT INTO doctors (name, specialization) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $specialization]);
    header("Location: index.html");
    exit();
}
?>