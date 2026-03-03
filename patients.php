<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.html");
    exit();
}

if(isset($_POST['add_patient'])){
    $name= $_POST['pname'];
    $contact= $_POST['pcontact'];
    $sql = "INSERT INTO patients (name, contact) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $contact]);
    header("Location: index.html");
    exit(); 
}
?>