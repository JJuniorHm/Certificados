<?php
require_once "../includes/conexion.php";

$conn = (new Conexion())->conectar();

$res = $conn->query("SELECT * FROM certificados ORDER BY created_at DESC");

$data = [];

while($row = $res->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);