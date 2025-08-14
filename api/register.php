<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    die(json_encode(['success' => false, 'message' => 'Datos no recibidos']));
}

// Validación básica
$requiredFields = ['username', 'password', 'nombre', 'edad', 'fechaNacimiento', 'correo', 'telefono'];
foreach ($requiredFields as $field) {
    if (empty($data[$field])) {
        die(json_encode(['success' => false, 'message' => "El campo $field es requerido"]));
    }
}

$conn = new mysqli('localhost', 'root', '', 'ionic_login');

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos']));
}

// Verificar si el usuario ya existe
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE username = ?");
$stmt->bind_param("s", $data['username']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    die(json_encode(['success' => false, 'message' => 'El nombre de usuario ya existe']));
}

// Insertar nuevo usuario
$stmt = $conn->prepare("INSERT INTO usuarios (username, password, nombre, edad, fechaNacimiento, correo, telefono) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param(
    "sssisss", 
    $data['username'],
    $data['password'],
    $data['nombre'],
    $data['edad'],
    $data['fechaNacimiento'],
    $data['correo'],
    $data['telefono']
);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Usuario registrado exitosamente']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al registrar usuario']);
}

$stmt->close();
$conn->close();
?>