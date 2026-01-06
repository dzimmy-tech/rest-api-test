<?php
header("Content-Type: application/json");

require 'Database.php';

$db = new Database();
$conn = $db->connect();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    // GET -> ambil semua user
    case 'GET':
        $stmt = $conn->query("SELECT * FROM users ORDER BY id ASC");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($users);
        break;

    // POST -> tambah user baru
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if(isset($data['name']) && isset($data['email'])) {
            $stmt = $conn->prepare("INSERT INTO users(name,email) VALUES(:name,:email)");
            $stmt->execute([
                ':name' => $data['name'],
                ':email' => $data['email']
            ]);
            echo json_encode(["message" => "User created"]);
        } else {
            echo json_encode(["message" => "Name and email required"]);
        }
        break;

    // PUT -> update user
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        if(isset($data['id']) && (isset($data['name']) || isset($data['email']))) {
            $sql = "UPDATE users SET name = COALESCE(:name, name), email = COALESCE(:email, email) WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':id' => $data['id'],
                ':name' => $data['name'] ?? null,
                ':email' => $data['email'] ?? null
            ]);
            echo json_encode(["message" => "User updated"]);
        } else {
            echo json_encode(["message" => "ID and at least one field required"]);
        }
        break;

    // DELETE -> hapus user
    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"), true);
        if(isset($data['id'])) {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
            $stmt->execute([':id' => $data['id']]);
            echo json_encode(["message" => "User deleted"]);
        } else {
            echo json_encode(["message" => "ID required"]);
        }
        break;

    default:
        echo json_encode(["message" => "Method not supported"]);
        break;
}
?>
