<?php

$host = 'localhost';
$dbname = 'epda';
$username = 'root';
$password = '';
$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$Id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$role = $_POST['role'];

$query = $pdo->prepare("INSERT INTO users (id, name, email, role) VALUES ('$Id', '$name', '$email', '$role')");
$query->execute();

header('Location:');//Location nouk mhr athae lyy file name add

?>