<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.html");
    exit();
}

if(isset($_POST['book_appointment'])){
    $patient_id= $_POST['pid'];
    $doctor_id= $_POST['did'];
    $appointment_date=$_POST['date'];
    $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$patient_id, $doctor_id, $appointment_date]);
    header("Location: index.html");
    exit();
}


if(isset($_POST['delete'])){
    $id= $_POST['aid'];
    $sql = "DELETE FROM appointments WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    header("Location: index.html");
    exit();
}


?>