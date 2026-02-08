<?php
header("Content-Type: application/json");
error_reporting(0); // hide warnings/notices that break JSON

include "../config/db.php"; // make sure this does NOT echo anything!

// --------------------------
// TEMP AUTH (Replace later)
// --------------------------
function requireAuth() {
    // Simulate a logged-in customer/admin
    return [
        "id" => 5,
        "role" => "customer" // change to "admin" for testing admin
    ];
}

$action = $_GET['action'] ?? 'list';
$uploadsFolder = "../uploads/";

// --------------------------
// ADD REVIEW
// --------------------------
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $user = requireAuth();
    if ($user['role'] !== 'customer') {
        http_response_code(403);
        echo json_encode(["error" => "Only customers can add reviews"]);
        exit;
    }

    $re_name         = $_POST['re_name'] ?? '';
    $re_comment      = $_POST['re_comment'] ?? '';
    $re_reating      = intval($_POST['re_reating'] ?? 0);
    $re_restaurant   = intval($_POST['re_restaurant'] ?? 0);
    $re_descrioption = $_POST['re_descrioption'] ?? '';

    if (!$re_name || !$re_comment || $re_reating < 1 || $re_reating > 5 || $re_restaurant <= 0) {
        http_response_code(422);
        echo json_encode(["error" => "Invalid input fields"]);
        exit;
    }

    $imagePath = "";
    if (!empty($_FILES['re_customerimage']['name'])) {
        if (!is_dir($uploadsFolder)) mkdir($uploadsFolder, 0755, true);
        $fname  = time() . "_" . basename($_FILES['re_customerimage']['name']);
        $target = $uploadsFolder . $fname;
        if (move_uploaded_file($_FILES['re_customerimage']['tmp_name'], $target)) {
            $imagePath = "uploads/" . $fname;
        }
    }

    $sql = "INSERT INTO review 
            (re_name, re_comment, re_reating, re_date, re_customer, re_restaurant, re_descrioption, re_customerimage)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $today = date("Y-m-d");
    $stmt->bind_param(
        "ssisiiss",
        $re_name,
        $re_comment,
        $re_reating,
        $today,
        $user['id'],
        $re_restaurant,
        $re_descrioption,
        $imagePath
    );

    if ($stmt->execute()) {
        echo json_encode(["message" => "Review added successfully", "re_id" => $conn->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $conn->error]);
    }
    exit;
}

// --------------------------
// LIST REVIEWS
// --------------------------
if ($action === 'list') {
    $sql = "SELECT rv.*, u.u_uname AS customer_uname, res.r_name AS restaurant_name
            FROM review rv
            LEFT JOIN users u ON rv.re_customer = u.u_id
            LEFT JOIN restaurant res ON rv.re_restaurant = res.r_id
            ORDER BY rv.re_date DESC";
    $result = $conn->query($sql);
    $rows = [];
    while ($row = $result->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows);
    exit;
}

// --------------------------
// DELETE REVIEW
// --------------------------
if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = requireAuth();
    $raw = json_decode(file_get_contents("php://input"), true) ?: $_POST;
    $re_id = intval($raw['re_id'] ?? 0);

    if ($re_id <= 0) {
        http_response_code(422);
        echo json_encode(["error" => "re_id required"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM review WHERE re_id = ?");
    $stmt->bind_param("i", $re_id);
    $stmt->execute();
    $existing = $stmt->get_result()->fetch_assoc();

    if (!$existing) {
        http_response_code(404);
        echo json_encode(["error" => "Review not found"]);
        exit;
    }

    if ($user['role'] !== 'admin' && $user['id'] != $existing['re_customer']) {
        http_response_code(403);
        echo json_encode(["error" => "Unauthorized"]);
        exit;
    }

    if ($existing['re_customerimage']) {
        $img = "../" . $existing['re_customerimage'];
        if (file_exists($img)) @unlink($img);
    }

    $del = $conn->prepare("DELETE FROM review WHERE re_id = ?");
    $del->bind_param("i", $re_id);
    if ($del->execute()) {
        echo json_encode(["message" => "Review deleted"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $conn->error]);
    }
    exit;
}

// --------------------------
// INVALID REQUEST
// --------------------------
http_response_code(400);
echo json_encode(["error" => "Invalid request"]);
exit;

?>
