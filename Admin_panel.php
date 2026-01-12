<?php
require "database/config.php"; 
require "admin_panel_component/Top_nav_part.php";

// Check admin login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: Admin_login.php");
    exit();
}

// 1. Total Books
$totalBooks = $con->query("SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'] ?? 0;

// 2. Available Books (status = 'available' and carrier_type_term not 0 or 1)
$availableBooks = $con->query("SELECT COUNT(*) as total FROM books WHERE status='available' AND carrier_type_term NOT IN ('0','1')")->fetch_assoc()['total'] ?? 0;

// 3. Borrowed Books (only those with status = 'Borrowed')
$borrowedBooks = $con->query("
    SELECT COUNT(DISTINCT b.book_id) AS total
    FROM borrower b
    JOIN books bk ON b.book_id = bk.book_id
    WHERE b.status = 'Borrowed'
      AND b.quantity > 0
      AND b.returned_quantity < b.quantity
")->fetch_assoc()['total'] ?? 0;


// 4. Overdue Books (return_date passed and not returned fully)
$overdueBooks = $con->query("
    SELECT COUNT(*) AS total
    FROM borrower b
    JOIN books bk ON b.book_id = bk.book_id
    WHERE b.return_date < CURDATE()
      AND b.return_date != '0000-00-00 00:00:00'
      AND b.returned_quantity < b.quantity
")->fetch_assoc()['total'] ?? 0;


// 5. Registered Users (status = 'active')
$registeredUsers = $con->query("SELECT COUNT(*) as total FROM users WHERE status='active'")->fetch_assoc()['total'] ?? 0;

// 5.1 Pending Users (any case: pending, Pending, PENDING)
$pendingUsers = $con->query("
    SELECT COUNT(*) as total 
    FROM users 
    WHERE LOWER(status) = 'pending'
")->fetch_assoc()['total'] ?? 0;

// 6. Active Borrowers Today
$activeBorrowersToday = $con->query("
    SELECT COUNT(DISTINCT user_id) as total
    FROM borrower
    WHERE DATE(borrow_date) = CURDATE()
")->fetch_assoc()['total'] ?? 0;


// 7. Messages / Alerts (admin column empty)
$messagesAlerts = $con->query("
    SELECT COUNT(*) as total
    FROM messages
    WHERE admin IS NULL OR admin = ''
")->fetch_assoc()['total'] ?? 0;

// 8. Most Borrowed Book (Top 1)
$mostBorrowed = $con->query("
    SELECT bk.title, SUM(b.quantity) AS total_borrowed
    FROM borrower b
    JOIN books bk ON b.book_id = bk.book_id
    GROUP BY bk.book_id
    ORDER BY total_borrowed DESC
    LIMIT 1
")->fetch_all(MYSQLI_ASSOC);

// 9. Borrow Requests (pending status)
$borrowRequests = $con->query("
    SELECT COUNT(*) AS total
    FROM borrower
    WHERE status = 'Pending'
")->fetch_assoc()['total'] ?? 0;


// 9. New Arrival Books (added within last 7 days)
$newArrivalBooks = $con->query("
    SELECT COUNT(*) as total 
    FROM books
    WHERE DATE(date_added) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
")->fetch_assoc()['total'] ?? 0;

// Damaged Books
$damagedBooks = $con->query("
    SELECT bk.title, SUM(bc.partial_quantity) AS total_damaged
    FROM book_condition bc
    JOIN books bk ON bc.book_id = bk.book_id
    WHERE bc.book_condition = 'damaged'
    GROUP BY bc.book_id
")->fetch_all(MYSQLI_ASSOC);

// Lost Books
$lostBooks = $con->query("
    SELECT bk.title, SUM(bc.partial_quantity) AS total_lost
    FROM book_condition bc
    JOIN books bk ON bc.book_id = bk.book_id
    WHERE bc.book_condition = 'lost'
    GROUP BY bc.book_id
")->fetch_all(MYSQLI_ASSOC);


// Today vs Yesterday
$todayCount = $con->query("SELECT COUNT(*) as total FROM borrower WHERE DATE(borrow_date) = CURDATE()")->fetch_assoc()['total'] ?? 0;
$yesterdayCount = $con->query("SELECT COUNT(*) as total FROM borrower WHERE DATE(borrow_date) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)")->fetch_assoc()['total'] ?? 0;

// This Month vs Last Month
$thisMonthCount = $con->query("SELECT COUNT(*) as total FROM borrower WHERE MONTH(borrow_date) = MONTH(CURDATE()) AND YEAR(borrow_date) = YEAR(CURDATE())")->fetch_assoc()['total'] ?? 0;
$lastMonthCount = $con->query("SELECT COUNT(*) as total FROM borrower WHERE MONTH(borrow_date) = MONTH(CURDATE() - INTERVAL 1 MONTH) AND YEAR(borrow_date) = YEAR(CURDATE() - INTERVAL 1 MONTH)")->fetch_assoc()['total'] ?? 0;

// This Year vs Last Year
$thisYearCount = $con->query("SELECT COUNT(*) as total FROM borrower WHERE YEAR(borrow_date) = YEAR(CURDATE())")->fetch_assoc()['total'] ?? 0;
$lastYearCount = $con->query("SELECT COUNT(*) as total FROM borrower WHERE YEAR(borrow_date) = YEAR(CURDATE() - INTERVAL 1 YEAR)")->fetch_assoc()['total'] ?? 0;

?>

<?php
// 📘 Count books per course
$courses = ['BSIT', 'BSBA', 'BEED', 'BSED', 'BSCRIM'];
$courseCounts = [];

$stmt = $con->prepare("
    SELECT COUNT(*) 
    FROM books 
    WHERE related_course = ?
    AND status != 'Archived'
");

foreach ($courses as $course) {
    $stmt->bind_param("s", $course);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $courseCounts[$course] = $count;
}

$stmt->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="css/admin_second.css">
<style>
/* Right content wrapper */
.right .content {
    padding: 20px;
    box-sizing: border-box;
}

/* Scrollable dashboard cards but hide scrollbar */
.dashboard-scroll {
    max-height: calc(100vh - 140px); /* adjust based on top nav + h2 height */
    overflow-y: scroll; /* still scrollable */
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE 10+ */
}

/* Hide scrollbar for WebKit browsers (Chrome, Safari, Edge) */
.dashboard-scroll::-webkit-scrollbar {
    display: none;
}

/* Dashboard grid layout */
.dashboard {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
    justify-content: flex-start;
}

/* Card styling */
.card {
    background: #fff;
    border-radius: 15px;
    padding: 30px 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    flex: 1 1 250px;
    max-width: 300px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
    transition: transform 0.2s;
    color: black;
    height: 140px; /* uniform height */
}
.card:hover { transform: translateY(-5px); }

/* Card content */
.card .icon { font-size: 36px; margin-bottom: 0px; }
.card .number { font-size: 32px; font-weight: bold; margin-top: 35px; text-align: center; }
.card .label { font-size: 16px; color: black; text-align: center; }

/* Card colors */
.card:nth-child(1) { background-color: #FFD6A5; }
.card:nth-child(2) { background-color: #FDFFB6; }
.card:nth-child(3) { background-color: #CAFFBF; }
.card:nth-child(4) { background-color: #9BF6FF; }
.card:nth-child(5) { background-color: #A0C4FF; }
.card:nth-child(6) { background-color: #BDB2FF; }
.card:nth-child(7) { background-color: #FFC6FF; }
.card:nth-child(8) { background-color: #FFADAD; }
.card:nth-child(9) { background-color: #FFC9A3; } /* Most Borrowed */
.card:nth-child(10) { background-color: #FFEDB3; } /* Damaged */
.card:nth-child(11) { background-color: #D3B3FF; } /* Lost */
.card:nth-child(12) { background-color: #A8E6CF; } /* Borrow Requests */
.card:nth-child(13) { background-color: #FFF3B0; } /* Pending Users */




</style>
</head>
<body>
<div class="right">
    <div class="content">
        <h2>Dashboard</h2>

        <!-- Scrollable cards container -->
        <div class="dashboard-scroll">
            <div class="dashboard">
                <div class="card">
                    <div class="icon">📚</div>
                    <div class="label">Total Books</div>
                    <div class="number"><?php echo $totalBooks; ?></div>
                </div>

                <div class="card">
                    <div class="icon">✅</div>
                    <div class="label">Available Books</div>
                    <div class="number"><?php echo $availableBooks; ?></div>
                    
                </div>

                <div class="card">
                    <div class="icon">🆕</div>
                    <div class="label">New Arrival Books</div>
                    <div class="number"><?php echo $newArrivalBooks; ?></div>
                    
                </div>

                <div class="card">
                    <div class="icon">📖</div>
                    <div class="label">Borrowed Books</div>
                    <div class="number"><?php echo $borrowedBooks; ?></div> 
                    
                </div>

                <div class="card">
                    <div class="icon">📥</div>
                    <div class="label">Borrow Requests</div>
                    <div class="number"><?php echo $borrowRequests; ?></div>
                </div>


                <div class="card">
                    <div class="icon">⚠️</div>
                    <div class="label">Overdue Books</div>
                    <div class="number"><?php echo $overdueBooks; ?></div>
                </div>


                <div class="card">
                    <div class="icon">💻</div>
                    <div class="label">BSIT Books</div>
                    <div class="number"><?= $courseCounts['BSIT']; ?></div>
                </div>

                <div class="card">
                    <div class="icon">📊</div>
                    <div class="label">BSBA Books</div>
                    <div class="number"><?= $courseCounts['BSBA']; ?></div>
                </div>

                <div class="card">
                    <div class="icon">📘</div>
                    <div class="label">BEED Books</div>
                    <div class="number"><?= $courseCounts['BEED']; ?></div>
                </div>

                <div class="card">
                    <div class="icon">🎓</div>
                    <div class="label">BSED Books</div>
                    <div class="number"><?= $courseCounts['BSED']; ?></div>
                </div>

                <div class="card">
                    <div class="icon">⚖️</div>
                    <div class="label">BSCRIM Books</div>
                    <div class="number"><?= $courseCounts['BSCRIM']; ?></div>
                </div>


                <div class="card">
                    <div class="icon">👤</div>
                    <div class="label">Registered Users</div>
                    <div class="number"><?php echo $registeredUsers; ?></div>
                </div>

                <div class="card">
                    <div class="icon">⏳</div>
                    <div class="label">Pending Users</div>
                    <div class="number"><?php echo $pendingUsers; ?></div>
                </div>


                <div class="card">
                    <div class="icon">🕒</div>
                    <div class="label">Active Borrowers Today</div>
                    <div class="number"><?php echo $activeBorrowersToday; ?></div>
                    
                </div>

                <div class="card">
                    <div class="icon">💬</div>
                    <div class="label">Messages / Alerts</div>
                    <div class="number"><?php echo $messagesAlerts; ?></div>
                    
                </div>

                <div class="card">
                    <div class="icon">🔥</div>
                    <div class="label">Most Borrowed Book</div>
                    <div class="number" style="font-size:16px; line-height:1.5;">
                        <?php
                            $rank = 1;
                            foreach($mostBorrowed as $book) {
                                echo "{$book['title']}<br>";
                                $rank++;
                            }
                        ?>
                    </div>
                    
                </div>

                <!-- Damaged Books Card -->
                <div class="card">
                    <div class="icon">📖⚡</div>
                    <div class="label">Damaged Books</div>
                    <div class="number" style="font-size:32px; line-height:1;">
                        <?php
                        $totalDamaged = array_sum(array_column($damagedBooks, 'total_damaged'));
                        echo $totalDamaged;
                        ?>  
                    </div>
                    
                </div>

                <!-- Lost Books Card -->
                <div class="card">
                    <div class="icon">📚❌</div>
                    <div class="label">Lost Books</div>
                    <div class="number" style="font-size:32px; line-height:1;">
                        <?php
                        $totalLost = array_sum(array_column($lostBooks, 'total_lost'));
                        echo $totalLost;
                        ?>
                    </div>
                    
                </div>

                <div class="card" style="flex: 1 1 100%; max-width: 100%; height:auto;">
                <canvas id="borrowComparisonChart"></canvas>
                </div>

                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                const ctx = document.getElementById('borrowComparisonChart').getContext('2d');

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Today vs Yesterday', 'This Month vs Last Month', 'This Year vs Last Year'],
                        datasets: [
                            {
                                label: 'Current',
                                data: [
                                    <?php echo $todayCount; ?>,
                                    <?php echo $thisMonthCount; ?>,
                                    <?php echo $thisYearCount; ?>
                                ],
                                backgroundColor: 'rgba(54, 162, 235, 0.7)'
                            },
                            {
                                label: 'Previous',
                                data: [
                                    <?php echo $yesterdayCount; ?>,
                                    <?php echo $lastMonthCount; ?>,
                                    <?php echo $lastYearCount; ?>
                                ],
                                backgroundColor: 'rgba(255, 99, 132, 0.7)'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 1 }
                            }
                        }
                    }
                });
                </script>



            </div>
        </div>
    </div>
</div>


<?php require "admin_panel_component/bottom_part.php"; ?>
</body>
</html>
