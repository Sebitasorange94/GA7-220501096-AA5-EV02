<?php
// Servicio web para registrar usuarios

header("Content-Type: application/json");
include "../config/db.php";

$usuario  = $_POST['usuario']  ?? '';
$password = $_POST['password'] ?? '';

if (trim($usuario) === '' || trim($password) === '') {
    echo json_encode([
        "error"   => true,
        "mensaje" => "Debe enviar usuario y contraseña."
    ]);
    exit;
}

// Verificar si ya existe
$sql  = "SELECT id FROM usuarios WHERE usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode([
        "error"   => true,
        "mensaje" => "El usuario ya existe."
    ]);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// Insertar usuario (para la evidencia, sin encriptar)
$sql  = "INSERT INTO usuarios (usuario, password) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $usuario, $password);

if ($stmt->execute()) {
    echo json_encode([
        "error"   => false,
        "mensaje" => "Registro exitoso."
    ]);
} else {
    echo json_encode([
        "error"   => true,
        "mensaje" => "Error al registrar usuario."
    ]);
}

$stmt->close();
$conn->close();
?>
