<?php
// Archivo: api/login.php
// Servicio web para REGISTRO e INICIO DE SESIÓN según el parámetro 'accion'

header("Content-Type: application/json");
include "../config/db.php";

// accion puede ser 'registro' o 'login'
$accion   = $_POST['accion']  ?? '';
$usuario  = $_POST['usuario'] ?? '';
$password = $_POST['password'] ?? '';

// Validación básica
if (trim($accion) === '' || trim($usuario) === '' || trim($password) === '') {
    echo json_encode([
        "error"   => true,
        "mensaje" => "Debe enviar accion, usuario y contraseña."
    ]);
    exit;
}

if ($accion === 'registro') {

    // ------------ LÓGICA DE REGISTRO ------------
    // Verificar si el usuario ya existe
    $sql = "SELECT id FROM usuarios WHERE usuario = ?";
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

    // Insertar nuevo usuario (para la evidencia, sin encriptar)
    $sql = "INSERT INTO usuarios (usuario, password) VALUES (?, ?)";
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
    exit;

} elseif ($accion === 'login') {

    // ------------ LÓGICA DE LOGIN ------------
    $sql = "SELECT id FROM usuarios WHERE usuario = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $usuario, $password);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode([
            "error"   => false,
            "mensaje" => "Autenticación satisfactoria"
        ]);
    } else {
        echo json_encode([
            "error"   => true,
            "mensaje" => "Error en la autenticación"
        ]);
    }

    $stmt->close();
    $conn->close();
    exit;

} else {

    // ------------ ACCIÓN NO RECONOCIDA ------------
    echo json_encode([
        "error"   => true,
        "mensaje" => "Acción no válida. Use 'registro' o 'login'."
    ]);
    exit;
}
?>
