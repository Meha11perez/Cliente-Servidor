<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username']) || !isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

require_once "../db.php";
$user_id = $_SESSION['user_id'];

// Obtener método HTTP
$method = $_SERVER['REQUEST_METHOD'];

// Leer JSON si es POST, PUT o DELETE
$input = json_decode(file_get_contents("php://input"), true);

switch($method){
    case 'GET':
        // Obtener items del usuario
        $stmt = $conn->prepare("SELECT id, name, created_at FROM items WHERE created_by=? ORDER BY id DESC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $items = [];
        while($row = $res->fetch_assoc()){
            $items[] = $row;
        }
        echo json_encode($items);
        break;

    case 'POST':
        if(!isset($input['name']) || empty(trim($input['name']))){
            http_response_code(400);
            echo json_encode(['error'=>'Nombre de item vacío']);
            exit;
        }
        $name = trim($input['name']);
        $stmt = $conn->prepare("INSERT INTO items (name, created_by, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("si", $name, $user_id);
        if($stmt->execute()){
            echo json_encode([
                'ok' => true,
                'id' => $stmt->insert_id,
                'name' => $name,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['error'=>'No se pudo crear el item']);
        }
        break;

    case 'PUT':
        if(!isset($input['id']) || !isset($input['name'])){
            http_response_code(400);
            echo json_encode(['error'=>'Datos incompletos']);
            exit;
        }
        $id = (int)$input['id'];
        $name = trim($input['name']);
        $stmt = $conn->prepare("UPDATE items SET name=? WHERE id=? AND created_by=?");
        $stmt->bind_param("sii", $name, $id, $user_id);
        if($stmt->execute()){
            echo json_encode(['ok'=>true]);
        } else {
            http_response_code(500);
            echo json_encode(['error'=>'No se pudo actualizar el item']);
        }
        break;

    case 'DELETE':
        if(!isset($input['id'])){
            http_response_code(400);
            echo json_encode(['error'=>'ID de item no proporcionado']);
            exit;
        }
        $id = (int)$input['id'];
        $stmt = $conn->prepare("DELETE FROM items WHERE id=? AND created_by=?");
        $stmt->bind_param("ii", $id, $user_id);
        if($stmt->execute()){
            echo json_encode(['ok'=>true]);
        } else {
            http_response_code(500);
            echo json_encode(['error'=>'No se pudo eliminar el item']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error'=>'Método no permitido']);
        break;
}
?>
