<?php
require_once "../database/config.php";

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['user_id'], $data['image_data'])) {
    $user_id = intval($data['user_id']);
    $image_data = $data['image_data'];

    // Extract mime type and base64 data
    if (preg_match('/^data:image\/(\w+);base64,/', $image_data, $type)) {
        $image_data = substr($image_data, strpos($image_data, ',') + 1);
        $image_data = str_replace(' ', '+', $image_data);
        $image = base64_decode($image_data);
        $extension = strtolower($type[1]); // e.g., png, jpg, gif

        // Validate allowed image types
        $allowed_types = ['png', 'jpg', 'jpeg', 'gif', 'webp'];
        if (!in_array($extension, $allowed_types)) {
            echo json_encode(['success' => false, 'message' => 'Invalid image type']);
            exit;
        }

        $fileName = 'user_' . $user_id . '_' . time() . '.' . $extension;
        $filePath = '../uploads/user_profile/' . $fileName;

        if (file_put_contents($filePath, $image)) {
            $stmt = $con->prepare("UPDATE users SET profile_picture = ? WHERE user_id = ?");
            $stmt->bind_param("si", $fileName, $user_id);
            $success = $stmt->execute();
            $stmt->close();

            echo json_encode(['success' => $success]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save image']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid image data']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
}
?>
