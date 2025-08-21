<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once "../db.php";

// Leer JSON enviado desde fetch
$input = json_decode(file_get_contents('php://input'), true);
$username = trim($input['username'] ?? '');
$password = trim($input['password'] ?? '');

if (!$username || !$password) {
    echo json_encode(['ok'=>false, 'msg'=>'Faltan datos']);
    exit;
}

// Buscar usuario en la base de datos
$stmt = $conn->prepare("SELECT id, username, password_hash FROM users WHERE username=? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows === 0){
    echo json_encode(['ok'=>false, 'msg'=>'Usuario no encontrado']);
    exit;
}

$user = $res->fetch_assoc();

// Verificar contraseña usando password_verify
if(!password_verify($password, $user['password_hash'])){
    echo json_encode(['ok'=>false, 'msg'=>'Contraseña incorrecta']);
    exit;
}

// Guardar sesión
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];

echo json_encode(['ok'=>true, 'msg'=>'Login exitoso']);
