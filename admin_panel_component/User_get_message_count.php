    <?php
    session_start();
    require "../database/config.php";

    header('Content-Type: application/json');

    if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
        echo json_encode(['count' => 0]);
        exit;
    }

    $user_id = $_SESSION['user_id'];

    try {
        $stmt = $con->prepare("
            SELECT COUNT(*) AS unread_count 
            FROM messages 
            WHERE receiver_id = ? AND admin = 'yes' AND is_read = 0
        ");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $count = $row['unread_count'] ?? 0;

        echo json_encode(['count' => intval($count)]);
        $stmt->close();
    } catch (Exception $e) {
        echo json_encode(['count' => 0]);
    }

    $con->close();
