<?php
session_start();

// $host='localhost';
$host='MySQL-8.4';
$username='root';
$password='';
$database='diplom_bd';

$conn=new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}
?>
