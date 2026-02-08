<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../config/db.php";

// ---------------- AUTH FUNCTIONS ----------------
function requireAuth() {
    // Replace this with your real authentication
    return ['u_id' => 1, 'role' => 'admin']; // logged-in admin user
}

function requireAdmin($user) {
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(["error" => "Admin only"]);
        exit;
    }
}

$action = $_GET['action'] ?? 'list';
$uploadsFolder = __DIR__ . "/uploads/";

// ---------- ADD RESTAURANT ----------
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = requireAuth();
    requireAdmin($user);
    $r_admin = $user['u_id']; // assign admin ID

    $r_name = $_POST['r_name'] ?? '';
    $r_type = intval($_POST['r_type'] ?? 0);
    $r_address = $_POST['r_address'] ?? '';
    $r_phonenumber1 = $_POST['r_phonenumber1'] ?? '';
    $r_phonumber2 = $_POST['r_phonumber2'] ?? null;
    $r_description = $_POST['r_description'] ?? '';

    if (!$r_name || !$r_type || !$r_address || !$r_phonenumber1) {
        http_response_code(422);
        echo json_encode(["error" => "Missing required fields"]);
        exit;
    }

    // Handle image upload
    $imagePath = "";
    if (!empty($_FILES['r_image']['name'])) {
        if (!is_dir($uploadsFolder)) mkdir($uploadsFolder, 0755, true);
        $fname = time() . "_" . basename($_FILES['r_image']['name']);
        $target = $uploadsFolder . "/" . $fname;
        if (move_uploaded_file($_FILES['r_image']['tmp_name'], $target)) {
            $imagePath = "uploads/" . $fname;
        }
    }

    $stmt = $conn->prepare("INSERT INTO restaurant 
        (r_name, r_type, r_address, r_phonenumber1, r_phonumber2, r_image, r_admin, r_description)
        VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param(
        "sissssis",
        $r_name,
        $r_type,
        $r_address,
        $r_phonenumber1,
        $r_phonumber2,
        $imagePath,
        $r_admin,
        $r_description
    );

    if ($stmt->execute()) {
        echo json_encode(["message" => "Restaurant added successfully", "r_id" => $conn->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}

// ---------- LIST ALL RESTAURANTS ----------
if ($action === 'list' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $res = $conn->query("
        SELECT r.*, t.t_name, u.u_uname as admin_uname
        FROM restaurant r
        LEFT JOIN type t ON r.r_type = t.t_id
        LEFT JOIN users u ON r.r_admin = u.u_id
    ");
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    echo json_encode($rows);
    exit;
}

// ---------- GET SINGLE RESTAURANT ----------
if ($action === 'get' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $r_id = intval($_GET['r_id'] ?? 0);
    if ($r_id <= 0) {
        http_response_code(422);
        echo json_encode(["error" => "r_id required"]);
        exit;
    }

    $stmt = $conn->prepare("
        SELECT r.*, t.t_name, u.u_uname as admin_uname
        FROM restaurant r
        LEFT JOIN type t ON r.r_type = t.t_id
        LEFT JOIN users u ON r.r_admin = u.u_id
        WHERE r.r_id = ?
    ");
    $stmt->bind_param("i", $r_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    echo json_encode($row ?: ["error" => "Not found"]);
    exit;
}

// ---------- UPDATE RESTAURANT ----------
if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = requireAuth();
    requireAdmin($user);

    $r_id = intval($_POST['r_id'] ?? 0);
    if ($r_id <= 0) {
        http_response_code(422);
        echo json_encode(["error" => "r_id required"]);
        exit;
    }

    // Fetch existing restaurant
    $stmt = $conn->prepare("SELECT * FROM restaurant WHERE r_id = ?");
    $stmt->bind_param("i", $r_id);
    $stmt->execute();
    $existing = $stmt->get_result()->fetch_assoc();
    if (!$existing) {
        http_response_code(404);
        echo json_encode(["error" => "Not found"]);
        exit;
    }

    $r_name = $_POST['r_name'] ?? $existing['r_name'];
    $r_type = intval($_POST['r_type'] ?? $existing['r_type']);
    $r_address = $_POST['r_address'] ?? $existing['r_address'];
    $r_phonenumber1 = $_POST['r_phonenumber1'] ?? $existing['r_phonenumber1'];
    $r_phonumber2 = $_POST['r_phonumber2'] ?? $existing['r_phonumber2'];
    $r_description = $_POST['r_description'] ?? $existing['r_description'];
    $imagePath = $existing['r_image'];

    // Update image if new file uploaded
    if (!empty($_FILES['r_image']['name'])) {
        if (!is_dir($uploadsFolder)) mkdir($uploadsFolder, 0755, true);
        $fname = time() . "_" . basename($_FILES['r_image']['name']);
        $target = $uploadsFolder . "/" . $fname;
        if (move_uploaded_file($_FILES['r_image']['tmp_name'], $target)) {
            // Delete old image
            if ($existing['r_image'] && file_exists(__DIR__ . "/" . $existing['r_image'])) {
                @unlink(__DIR__ . "/" . $existing['r_image']);
            }
            $imagePath = "uploads/" . $fname;
        }
    }

    $stmt = $conn->prepare("
        UPDATE restaurant SET 
            r_name=?, r_type=?, r_address=?, r_phonenumber1=?, r_phonumber2=?, r_image=?, r_description=? 
        WHERE r_id=?
    ");
    $stmt->bind_param("sisssssi", $r_name, $r_type, $r_address, $r_phonenumber1, $r_phonumber2, $imagePath, $r_description, $r_id);

    if ($stmt->execute()) echo json_encode(["message" => "Updated"]);
    else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}

// ---------- DELETE RESTAURANT ----------
if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = requireAuth();
    requireAdmin($user);

    $r_id = intval($_POST['r_id'] ?? 0);
    if ($r_id <= 0) {
        http_response_code(422);
        echo json_encode(["error" => "r_id required"]);
        exit;
    }

    // Delete image if exists
    $stmt = $conn->prepare("SELECT r_image FROM restaurant WHERE r_id = ?");
    $stmt->bind_param("i", $r_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row && $row['r_image']) {
        $path = __DIR__ . "/" . $row['r_image'];
        if (file_exists($path)) @unlink($path);
    }

    $stmt = $conn->prepare("DELETE FROM restaurant WHERE r_id = ?");
    $stmt->bind_param("i", $r_id);
    if ($stmt->execute()) echo json_encode(["message" => "Deleted"]);
    else {
        http_response_code(500);
        echo json_encode(["error" => $stmt->error]);
    }
    exit;
}

// ---------- Invalid Request ----------
http_response_code(400);
echo json_encode(["error" => "Invalid request"]);
exit;
?>
