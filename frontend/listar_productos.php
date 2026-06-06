<?php
header('Content-Type: application/json');

$host = "172.31.43.24";
$db = "techzone_db";
$user = "techzone_user";
$password = "techzone123";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT id_producto, nombre, descripcion, precio, stock, imagen 
        FROM productos 
        WHERE estado = 'activo'";

$result = $conn->query($sql);

$productos = [];

while ($row = $result->fetch_assoc()) {
    $productos[] = [
        "id" => $row["id_producto"],
        "name" => $row["nombre"],
        "description" => $row["descripcion"],
        "price" => floatval($row["precio"]),
        "stock" => intval($row["stock"]),
        "image" => $row["imagen"] ?: "images/default.jpg"
    ];
}

echo json_encode($productos);

$conn->close();
?>
