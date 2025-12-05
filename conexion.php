<?php
$conn = new mysqli("localhost", "practica_user", "practica_user", "practica_db");

if ($conn->connect_errno) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>