<?php

$dsn = "mysql:host=localhost;dbname=sistema_clientes;charset=utf8";
$user = "root";
$pass = "";
$opciones = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
];

try {

    $PDO = new PDO($dsn, $user, $pass, $opciones);
} catch (PDOEXCEPTION $e) {
    echo "error:" . $e->getMessage();
}
