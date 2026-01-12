    <?php
    session_start();
    require "database/config.php";

    // ✅ Redirect if not logged in
    if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
        header("Location: index.php");
        exit();
    }

    // ✅ Default background and logo
    $backgroundImage = "img/background.jpg";
    $logoImage = "img/logo.png";

    // ✅ Fetch background and logo from settings table
    $sql = "SELECT background_image, logo_image FROM settings LIMIT 1";
    $result = mysqli_query($con, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (!empty($row['background_image']) && file_exists("img/" . $row['background_image'])) {
            $backgroundImage = "img/" . $row['background_image'];
        }
        if (!empty($row['logo_image']) && file_exists("img/" . $row['logo_image'])) {
            $logoImage = "img/" . $row['logo_image'];
        }
    }

    // ✅ Fetch logged-in user's info
    $user_id = $_SESSION['user_id'];
    $query = "SELECT fullname FROM users WHERE user_id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SCC Library - Borrowing History</title>
        <link rel="stylesheet" href="css/first.css">
        <style>
            body {
                position: relative;
                background: url('<?php echo htmlspecialchars($backgroundImage); ?>') no-repeat center center fixed;
                background-size: cover;
                color: black;
                z-index: 0;
            }

            /* ✅ Dark overlay for the background */
            body::before {
                content: "";
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.8); /* Adjust opacity (0.5 = 50% dark) */
                z-index: -1; /* Keeps it behind all content */
            }

            .history_container {
                max-width: 1100px;
                margin: 50px auto;
                background: rgba(255,255,255,0.95);
                padding: 20px;
                border-radius: 12px;
                box-shadow: 0 3px 6px rgba(0,0,0,0.2);
                position: relative;
            }

            .for_logo {
                text-align: center;
                margin-top: 20px;
            }
            .for_logo img {
                max-width: 75px;
            }
            .history_container h2 {
                font-size: 1.5rem;
                text-align: center;
                margin: 20px 0;
            }
            .table-responsive {
                width: 100%;
                overflow-x: auto;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                min-width: 600px;
            }
            th, td {
                padding: 10px;
                border-bottom: 1px solid #ddd;
                text-align: left;
                white-space: nowrap;
            }
            th {
                background: #2e7d32;
                color: #fff;
            }
            .status-badge {
                color: white;
                font-weight: bold;
                padding: 4px 8px;
                border-radius: 12px;
                font-size: 0.85em;
                text-transform: capitalize;
                display: inline-block;
            }
            a.back_link {
                display: inline-block;
                margin-top: 20px;
                color: #2e7d32;
                text-decoration: none;
                font-weight: bold;
            }
            a.back_link:hover {
                text-decoration: underline;
            }

            /* ✅ Responsive Adjustments */
            @media (max-width: 768px) {
                .history_container {
                    padding: 15px;
                    margin: 30px 10px;
                }
                .history_container h2 {
                    font-size: 1.2rem;
                }
                table {
                    font-size: 0.9rem;
                }
            }
            @media (max-width: 480px) {
                .history_container h2 {
                    font-size: 1rem;
                }
                th, td {
                    font-size: 0.8rem;
                    padding: 6px;
                }
                .status-badge {
                    font-size: 0.75em;
                    padding: 3px 6px;
                }
            }
        </style>
    </head>
    <body>
        <div class="for_logo">
            <img src="<?php echo htmlspecialchars($logoImage); ?>" alt="Library Logo">
        </div>

        <div class="history_container">
            <h2>📖 Borrowing History of <?php echo htmlspecialchars($user['fullname']); ?></h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>Quantity</th>
                            <th>Borrow Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $borrow_query = "
                        SELECT 
                            bk.title AS book_title, 
                            b.borrow_id,
                            b.quantity, 
                            b.borrow_date, 
                            b.return_date, 
                            b.status,
                            bc.book_condition
                        FROM borrower b
                        JOIN books bk ON b.book_id = bk.book_id
                        LEFT JOIN book_condition bc ON bc.borrow_id = b.borrow_id
                        WHERE b.user_id = ?
                        ORDER BY b.borrow_date DESC
                    ";

                    $stmt = $con->prepare($borrow_query);
                    $stmt->bind_param("i", $user_id);
                    $stmt->execute();
                    $borrow_result = $stmt->get_result();

                    if ($borrow_result->num_rows > 0):
                        while ($row = $borrow_result->fetch_assoc()):
                            $status = strtolower($row['status']);
                            $condition = strtolower($row['book_condition'] ?? '');
                            switch ($status) {
                                case 'borrowed': $bgColor = "#28a745"; break;
                                case 'pending':  $bgColor = "#fd7e14"; break;
                                case 'partial':  $bgColor = "#6f42c1"; break;
                                case 'returned': $bgColor = "#007bff"; break;
                                default:         $bgColor = "#6c757d"; break;
                            }
                            $statusText = ucfirst($status);
                            if ($status === 'returned') {
                                if ($condition === 'damaged') {
                                    $statusText = "Returned but Damaged";
                                    $bgColor = "#dc3545";
                                } elseif ($condition === 'lost') {
                                    $statusText = "Lost not Returned";
                                    $bgColor = "#343a40";
                                }
                            }
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($row['book_title']); ?></td>
                            <td><?= (int)$row['quantity']; ?></td>
                            <td><?= (new DateTime($row['borrow_date']))->format('M. j, Y \a\t g:ia'); ?></td>
                            <td>
                                <?php 
                                    if (!empty($row['return_date']) && $row['return_date'] !== '0000-00-00 00:00:00') {
                                        echo (new DateTime($row['return_date']))->format('M. j, Y \a\t g:ia');
                                    } else {
                                        echo "—";
                                    }
                                ?>
                            </td>
                            <td><span class="status-badge" style="background: <?= $bgColor ?>;"><?= htmlspecialchars($statusText); ?></span></td>
                        </tr>
                    <?php 
                        endwhile;
                    else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center;">No borrowing history found.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <p style="text-align:center;">
                <a href="User_dashboard.php" class="back_link">⬅ Back to Dashboard</a>
            </p>
        </div>
    </body>
    </html>
