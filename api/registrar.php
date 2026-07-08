<?php
include("../config/db.php");

header('Content-Type: application/json');

// Recibir datos
$matricula = $_POST['matricula'] ?? '';
$password = $_POST['password'] ?? '';
$confirmar = $_POST['confirmar'] ?? '';

// ============================================
// 1. Validar campos vacíos
// ============================================

if (empty($matricula) || empty($password) || empty($confirmar)) {
    echo json_encode(["status" => "error", "mensaje" => "Campos vacíos"]);
    exit;
}

// ============================================
// 2. Validar contraseña
// 5-8 caracteres, mayúscula, minúscula, número y símbolo
// ============================================

if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{5,8}$/', $password)) {
    echo json_encode([
        "status" => "error",
        "mensaje" => "La contraseña no cumple con los requisitos"
    ]);
    exit;
}

// ============================================
// 3. Confirmar contraseña
// ============================================

if ($password !== $confirmar) {
    echo json_encode([
        "status" => "error",
        "mensaje" => "Las contraseñas no coinciden"
    ]);
    exit;
}

// ============================================
// 4. Verificar que la matrícula exista
// ============================================

$sql = "SELECT * FROM alumnos WHERE matricula = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $matricula);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode([
        "status" => "error",
        "mensaje" => "Matrícula no válida"
    ]);
    exit;
}

// ============================================
// 5. Verificar si ya tiene contraseña
// ============================================

$sql = "SELECT * FROM credenciales WHERE matricula = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $matricula);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "mensaje" => "El usuario ya está registrado"
    ]);
    exit;
}

// ============================================
// 6. Guardar contraseña (HASH)
// ============================================

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO credenciales (matricula, password_hash) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $matricula, $hash);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "ok",
        "mensaje" => "Registro exitoso"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "mensaje" => "Error al registrar"
    ]);
}
?>