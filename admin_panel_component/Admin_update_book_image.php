<?php
require_once "../database/config.php";

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['book_id'], $data['image_data'])) {
    $book_id = intval($data['book_id']);

    // Extract MIME type
    if (preg_match('/^data:image\/(\w+);base64,/', $data['image_data'], $type)) {
        $ext = strtolower($type[1]); // jpg, jpeg, png, gif, webp
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ext, $allowed)) {
            echo json_encode(['success' => false, 'error' => 'Invalid file type']);
            exit;
        }

        // Remove the base64 header
        $image_data = substr($data['image_data'], strpos($data['image_data'], ',') + 1);
        $image_data = str_replace(' ', '+', $image_data);
        $image = base64_decode($image_data);

        if ($image === false) {
            echo json_encode(['success' => false, 'error' => 'Base64 decode failed']);
            exit;
        }

        // Save file with correct extension
        $fileName = 'book_' . $book_id . '_' . time() . '.' . $ext;
        $filePath = '../uploads/book_images/' . $fileName;
        file_put_contents($filePath, $image);

        // Update DB
        $stmt = $con->prepare("UPDATE books SET book_image = ? WHERE book_id = ?");
        $stmt->bind_param("si", $fileName, $book_id);
        $success = $stmt->execute();
        $stmt->close();

        echo json_encode(['success' => $success, 'file' => $fileName]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid image format']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Missing parameters']);
}
?>
