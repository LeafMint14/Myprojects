<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once '../config/database.php';
include_once '../models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents("php://input"), true);

switch($method) {
    case 'GET':
        if(isset($_GET['id'])) {
            $user->id = $_GET['id'];
            if($user->readOne()) {
                http_response_code(200);
                echo json_encode([
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'status' => $user->status,
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at
                ]);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'User not found.']);
            }
        } else {
            $stmt = $user->read();
            $num = $stmt->rowCount();
            
            if($num > 0) {
                $users_arr = array();
                $users_arr["users"] = array();
                
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    array_push($users_arr["users"], $row);
                }
                
                http_response_code(200);
                echo json_encode($users_arr);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'No users found.']);
            }
        }
        break;

    case 'POST':
        if(!empty($input['name']) && !empty($input['email'])) {
            $user->name = $input['name'];
            $user->email = $input['email'];
            $user->phone = $input['phone'] ?? '';
            $user->status = $input['status'] ?? 'active';
            
            if($user->create()) {
                http_response_code(201);
                echo json_encode(['message' => 'User created successfully.']);
            } else {
                http_response_code(503);
                echo json_encode(['message' => 'Unable to create user.']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Unable to create user. Data is incomplete.']);
        }
        break;

    case 'PUT':
        if(!empty($input['id']) && !empty($input['name']) && !empty($input['email'])) {
            $user->id = $input['id'];
            $user->name = $input['name'];
            $user->email = $input['email'];
            $user->phone = $input['phone'] ?? '';
            $user->status = $input['status'] ?? 'active';
            
            if($user->update()) {
                http_response_code(200);
                echo json_encode(['message' => 'User updated successfully.']);
            } else {
                http_response_code(503);
                echo json_encode(['message' => 'Unable to update user.']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Unable to update user. Data is incomplete.']);
        }
        break;

    case 'PATCH':
        if(!empty($input['id'])) {
            $user->id = $input['id'];
            $user->name = $input['name'] ?? null;
            $user->email = $input['email'] ?? null;
            $user->phone = $input['phone'] ?? null;
            $user->status = $input['status'] ?? null;
            
            if($user->patch()) {
                http_response_code(200);
                echo json_encode(['message' => 'User updated successfully.']);
            } else {
                http_response_code(503);
                echo json_encode(['message' => 'Unable to update user.']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Unable to update user. ID is required.']);
        }
        break;

    case 'DELETE':
        if(!empty($input['id'])) {
            $user->id = $input['id'];
            
            if($user->delete()) {
                http_response_code(200);
                echo json_encode(['message' => 'User deleted successfully.']);
            } else {
                http_response_code(503);
                echo json_encode(['message' => 'Unable to delete user.']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['message' => 'Unable to delete user. ID is required.']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['message' => 'Method not allowed.']);
        break;
}
?>