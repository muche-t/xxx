<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../../../backend/config/db.php';

$successMsg = '';
$errorMsg   = '';

/*
⚠️ IMPORTANT
CHANGE THESE TWO VALUES
They MUST EXIST in DB
*/
$restaurantId = 5; // <-- EXISTING r_id from restaurant table
$customerId   = 1; // <-- EXISTING customer/user id

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = trim($_POST['name']);
    $rating  = intval($_POST['rating']);
    $comment = trim($_POST['comment']);

    if ($name === '' || $rating <= 0 || $comment === '') {
        $errorMsg = "All fields are required";
    } else {

        // IMAGE UPLOAD
        $imageName = null;
        if (!empty($_FILES['photo']['name'])) {
            $uploadDir = "../../uploads/reviews/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $imageName = time() . "_" . basename($_FILES['photo']['name']);
            $target = $uploadDir . $imageName;
            move_uploaded_file($_FILES['photo']['tmp_name'], $target);
        }

        // 🔒 VERIFY RESTAURANT EXISTS (PREVENT FK ERROR)
        $check = $conn->prepare("SELECT r_id FROM restaurant WHERE r_id = ?");
        $check->bind_param("i", $restaurantId);
        $check->execute();
        $check->store_result();

        if ($check->num_rows === 0) {
            $errorMsg = "Restaurant does not exist.";
        } else {

            // INSERT REVIEW (MATCHES TABLE)
            $stmt = $conn->prepare("
                INSERT INTO review
                (re_name, re_reating, re_comment, re_customerimage, re_customer, re_restaurant, re_date)
                VALUES (?, ?, ?, ?, ?, ?, CURDATE())
            ");

            $stmt->bind_param(
                "sissii",
                $name,
                $rating,
                $comment,
                $imageName,
                $customerId,
                $restaurantId
            );

            $stmt->execute();
            $successMsg = "Review submitted successfully!";
            $stmt->close();
        }
        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Submit Review</title>
<style>
body { font-family: Arial; background:#f4f4f4; }
.review-box {
    width: 400px;
    margin: 40px auto;
    background:#fff;
    padding: 20px;
    border-radius: 10px;
}
input, textarea, button {
    width:100%;
    padding:10px;
    margin-top:10px;
}
button {
    background:#fac031;
    border:none;
    font-size:16px;
    cursor:pointer;
}
.success { color:green; }
.error { color:red; }
.star-rating input { display:none; }
.star-rating label {
    font-size: 25px;
    color: #ccc;
    cursor: pointer;
}
.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label {
    color: #fac031;
}
</style>
</head>

<body>

<div class="review-box">
<h2>Write a Review</h2>

<?php if ($successMsg) echo "<p class='success'>$successMsg</p>"; ?>
<?php if ($errorMsg)   echo "<p class='error'>$errorMsg</p>"; ?>

<form method="POST" enctype="multipart/form-data">

    <label>Name</label>
    <input type="text" name="name" required>

    <label>Rating</label>
    <div class="star-rating">
        <input type="radio" id="5" name="rating" value="5"><label for="5">★</label>
        <input type="radio" id="4" name="rating" value="4"><label for="4">★</label>
        <input type="radio" id="3" name="rating" value="3"><label for="3">★</label>
        <input type="radio" id="2" name="rating" value="2"><label for="2">★</label>
        <input type="radio" id="1" name="rating" value="1"><label for="1">★</label>
    </div>

    <label>Comment</label>
    <textarea name="comment" required></textarea>

    <label>Photo</label>
    <input type="file" name="photo" accept="image/*">

    <button type="submit">Submit Review</button>
</form>
</div>

</body>
</html>
