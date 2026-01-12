<?php
session_start();
require "../database/config.php";

header("Content-Type: application/json"); // ✅ Important

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Not logged in"]);
    exit();
}

$user_id = $_SESSION['user_id'];

$data = json_decode(file_get_contents("php://input"), true);
if (!$data || !isset($data['image'])) {
    echo json_encode(["success" => false, "message" => "No image received"]);
    exit();
}

$imageData = $data['image'];

// ✅ Detect format (png or jpeg)
if (strpos($imageData, "data:image/png;base64,") === 0) {
    $imageData = str_replace("data:image/png;base64,", "", $imageData);
    $ext = "png";
} elseif (strpos($imageData, "data:image/jpeg;base64,") === 0) {
    $imageData = str_replace("data:image/jpeg;base64,", "", $imageData);
    $ext = "jpg";
} else {
    echo json_encode(["success" => false, "message" => "Unsupported image format"]);
    exit();
}

$imageData = str_replace(" ", "+", $imageData);
$imageBinary = base64_decode($imageData);

if (!$imageBinary) {
    echo json_encode(["success" => false, "message" => "Decoding failed"]);
    exit();
}

// ✅ Always save in root uploads/user_profile/
$uploadDir = __DIR__ . "/../uploads/user_profile/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

$filename = "user_" . $user_id . "_" . time() . "." . $ext;
$filepath = $uploadDir . $filename;

if (file_put_contents($filepath, $imageBinary)) {
    // ✅ Update DB with filename only
    $stmt = $con->prepare("UPDATE users SET profile_picture=? WHERE user_id=?");
    $stmt->bind_param("si", $filename, $user_id);
    $stmt->execute();
    $stmt->close();

    echo json_encode([
        "success" => true,
        "filepath" => "uploads/user_profile/" . $filename // 👈 path for <img src="">
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to save image"]);
}
?>
