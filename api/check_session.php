<?php
error_reporting(0); // Desactiva errores para producción
ini_set('display_errors', 0);

session_start();
header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

// Verificar si hay sesión activa
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    echo json_encode([
        'authenticated' => true, 
        'username' => $_SESSION['username'],
        'user_id' => $_SESSION['user_id']
    ]);
} else {
    http_response_code(401);
    echo json_encode(['authenticated' => false]);
}
exit;
?>