<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "matematica";

$conn = mysqli_connect($hostname, $username, $password, $database);
if (!$conn) {
    die("Conexão falhou: " . mysqli_connect_error());
}

$conexao = $conn;
?>