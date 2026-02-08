<?php
header('Content-Type: application/json');
include '../config/db.php';

function sanitize($conn, $data) {
    return mysqli_real_escape_string($conn, trim($data));
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// ---------- GET ALL USERS ----------
if ($method === 'GET') {
    $result = $conn->query("SELECT u_id, u_uname, u_email, u_role FROM users");
    $users = [];
    while ($row = $result->fetch_assoc()) $users[] = $row;
    echo json_encode($users);
    exit;
}

// ---------- DELETE USER ----------
if ($method === "POST" && $action === "delete") {
    $id = intval($_POST['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(["error" => "Invalid user ID"]);
        exit;
    }

    $sql = "DELETE FROM users WHERE u_id = $id";
    if ($conn->query($sql)) {
        echo json_encode(["message" => "User deleted successfully"]);
    } else {
        echo json_encode(["error" => $conn->error]);
    }
    exit;
}

// Invalid action
echo json_encode(["error" => "Invalid action"]);
exit;
?>
