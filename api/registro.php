<?php
error_reporting(E_ALL);
ini_set('display_errors', 1); // no mostrar errores como HTML

session_start();
header('Content-Type: application/json');

// --- conexión ---
require_once "../db.php"; // asegúrate de que $conn está definido

if (!$conn || $conn->connect_error) {
    echo json_encode(['ok' => false, 'msg' => 'Error de conexión: ' . $conn->connect_error]);
    exit;
}

// --- leer datos JSON ---
$input = json_decode(file_get_contents('php://input'), true);

$username = trim($input['username'] ?? '');
$password = trim($input['password'] ?? '');

// --- validar ---
if (!$username || !$password) {
    echo json_encode(['ok'=>false,'msg'=>'Faltan datos']);
    exit;
}

// --- verificar usuario existente ---
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
if (!$stmt) {
    echo json_encode(['ok'=>false,'msg'=>'Error en consulta: ' . $conn->error]);
    exit;
}

$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode(['ok'=>false,'msg'=>'El usuario ya existe']);
    $stmt->close();
    exit;
}
$stmt->close();

// --- insertar nuevo usuario ---
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
if (!$stmt) {
    echo json_encode(['ok'=>false,'msg'=>'Error en inserción: ' . $conn->error]);
    exit;
}
$stmt->bind_param("ss", $username, $hash);

if ($stmt->execute()) {
    $user_id = $stmt->insert_id;

    $_SESSION['username'] = $username;
    $_SESSION['user_id']  = $user_id;

    echo json_encode(['ok'=>true,'msg'=>'Registro exitoso']);
} else {
    echo json_encode(['ok'=>false,'msg'=>'Error al guardar el usuario: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
