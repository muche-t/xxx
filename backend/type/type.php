<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../config/db.php";

// ------------------------
// Temporary auth functions
// ------------------------
function requireAuth() {
    return ["role" => "admin"]; // pretend logged in as admin
}

function requireAdmin($user) {
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(["error" => "Admin access required"]);
        exit;
    }
}

// ------------------------
// Get action
// ------------------------
$action = $_GET['action'] ?? 'list';

// Helper to get input data from POST or JSON
function getInput($key) {
    if (isset($_POST[$key])) return $_POST[$key];
    $input = json_decode(file_get_contents("php://input"), true);
    return $input[$key] ?? null;
}

// ---------- ADD ----------
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = requireAuth(); 
    requireAdmin($user);

    $t_name = getInput('t_name');
    if (!$t_name) {
        http_response_code(422);
        echo json_encode(["error" => "t_name is required"]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO type (t_name) VALUES (?)");
    $stmt->bind_param("s", $t_name);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Type added", "t_id" => $conn->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $conn->error]);
    }
    exit;
}

// ---------- LIST ----------
if ($action === 'list' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $res = $conn->query("SELECT t_id, t_name FROM type");
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    echo json_encode($rows);
    exit;
}

// ---------- GET ----------
if ($action === 'get' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $t_id = intval($_GET['t_id'] ?? 0);
    if ($t_id <= 0) {
        http_response_code(422);
        echo json_encode(["error" => "t_id is required"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT t_id, t_name FROM type WHERE t_id = ?");
    $stmt->bind_param("i", $t_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    echo json_encode($row ?: ["error" => "Not found"]);
    exit;
}

// ---------- UPDATE ----------
if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = requireAuth(); 
    requireAdmin($user);

    $t_id = intval(getInput('t_id'));
    $t_name = getInput('t_name');
    if ($t_id <= 0 || !$t_name) {
        http_response_code(422);
        echo json_encode(["error" => "t_id and t_name are required"]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE type SET t_name = ? WHERE t_id = ?");
    $stmt->bind_param("si", $t_name, $t_id);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Updated"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $conn->error]);
    }
    exit;
}

// ---------- DELETE ----------
if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = requireAuth(); 
    requireAdmin($user);

    $t_id = intval(getInput('t_id'));
    if ($t_id <= 0) {
        http_response_code(422);
        echo json_encode(["error" => "t_id is required"]);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM type WHERE t_id = ?");
    $stmt->bind_param("i", $t_id);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Deleted"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $conn->error]);
    }
    exit;
}

// ---------- DEFAULT ----------
http_response_code(400);
echo json_encode(["error" => "Invalid request"]);
exit;
?>
