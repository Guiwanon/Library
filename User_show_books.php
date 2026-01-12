<?php
session_start();
require "database/config.php";

// Get the current background and logo from settings table
$backgroundImage = "img/background.jpg"; // default fallback
$logoImage = "img/logo.png"; // default fallback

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

// Redirect if not logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: index.php");
    exit();
}

// Get logged-in user type
$user_id = $_SESSION['user_id'];
$user_type = "Student"; // default
$user_result = $con->prepare("SELECT user_type FROM users WHERE user_id = ?");
$user_result->bind_param("i", $user_id);
$user_result->execute();
$user_result = $user_result->get_result();
if ($user_result && $user_result->num_rows > 0) {
    $user_type = $user_result->fetch_assoc()['user_type'];
}

// Handle search input
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// Set max borrow per book based on database user type
$maxBorrow = (strtolower($user_type) === 'student') ? 3 : 10;


// Base query
$query = "SELECT book_id, title, isbn, issn, edition, place_of_production, 
                 name_of_producer, date_of_production, copyright_notice, 
                 ddc_number, dimensions, carrier_type_term, personal_term, 
                 status, book_image 
          FROM books 
          WHERE carrier_type_term IS NOT NULL 
            AND carrier_type_term != '' 
            AND carrier_type_term != '0'
            AND carrier_type_term REGEXP '^[0-9]+$'";

// Filter by user type
if ($user_type === "student") {
    $query .= " AND status = 'available'";
} else { // Faculty or Staff
    $query .= " AND (status = 'available' OR status = 'available for faculty/staff only')";
}

// Search filter
if (!empty($search)) {
    $safe_search = $con->real_escape_string($search);
    $query .= " AND (title LIKE '%$safe_search%' 
                     OR isbn LIKE '%$safe_search%' 
                     OR relator_term LIKE '%$safe_search%')";
}

// Order by title
$query .= " ORDER BY title ASC";

$result = $con->query($query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCC Library - Show Books</title>
    <link rel="stylesheet" href="css/first.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .books_container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
            justify-content: center;
            width: 95%;
        }

        .book_card {
            flex: 0 1 220px;
            max-width: 250px;
            background: #fff;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            align-items: start;
            color: black;
        }
        .book_cover {
            width: 100%;
            height: 100%;
            height: auto;
            object-fit: cover;
            margin-bottom: 10px;
            border: 2px solid #2e7d32;
            border-radius: 6px;
        }
        .book_card h3 {
            font-size: 18px;
            margin: 10px 0 5px;
            text-align: center;
            width: 100%;
        }
        .book_card p {
            margin: 3px 0;
            font-size: 14px;
            text-align: start;
            width: 100%;
        }
        .borrow_btn {
            background: white;
            border: 1px solid black;
            color: black;
            padding: 8px 12px;
            margin-top: 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s;
            align-self: end;
            position: absolute;
        }
        .borrow_btn:hover {
            background: black;
            color: white;
        }

        /* ✅ Search + Back container */
        .search_back_container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin: 10px 0;
            flex-wrap: wrap; /* ✅ stack on small screens */
        }

        .search_back_container form {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .search_back_container input[type="text"] {
            padding: 8px;
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .search_back_container button {
            padding: 8px 12px;
            border: none;
            background: #2e7d32;
            color: #fff;
            border-radius: 6px;
            cursor: pointer;
        }

        .search_back_container a {
            padding: 8px 12px;
            background: #b71c1c;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
        }

        /* ✅ Responsive */
        @media (max-width: 600px) {
            .book_card {
                flex: 1 1 100%; /* full width on small screens */
                max-width: 100%;
            }
            .search_back_container {
                flex-direction: column;
            }
            .search_back_container form {
                width: 100%;
                justify-content: center;
            }
            .search_back_container input[type="text"] {
                width: 100%;
            }
            .search_back_container a {
                width: 15%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
    <div class="for_logo">
            <img src="<?php echo htmlspecialchars($logoImage); ?>" alt="Logo" id="logoImage">
        </div>
        <div class="for_bg">
            <img src="<?php echo htmlspecialchars($backgroundImage); ?>" alt="Background" id="bgImage">
        </div>

        <h2 style="text-align:center; margin-top:20px;">
            📚 Available Books
        </h2>

        <!-- ✅ Search + Back -->
        <div class="search_back_container">
            <!-- Search Bar -->
            <form method="get" action="">
                <input type="text" name="search" placeholder="Search by Title, ISBN, or Author"
                    value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
            </form>

            <!-- Back Link -->
            <a href="User_dashboard.php">Back</a>
        </div>

        <div class="books_container">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="book_card">
                        <img src="<?php echo !empty($row['book_image']) && file_exists('uploads/book_images/' . $row['book_image']) 
                                    ? 'uploads/book_images/' . htmlspecialchars($row['book_image']) 
                                    : 'uploads/book_images/default_book.png'; ?>" 
                             alt="Book Cover" class="book_cover">

                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p><b>Author:</b> <?php echo htmlspecialchars($row['personal_term']); ?></p>
                        <p><b>ISBN:</b> <?php echo htmlspecialchars($row['isbn']); ?></p>
                        <p><b>ISSN:</b> <?php echo htmlspecialchars($row['issn']); ?></p>
                        <p><b>Edition:</b> <?php echo htmlspecialchars($row['edition']); ?></p>
                        <p><b>Volume:</b> <?php echo htmlspecialchars($row['carrier_type_term']); ?></p>
                        <p><b>Place of Production:</b> <?php echo htmlspecialchars($row['place_of_production']); ?></p>
                        <p><b>Producer:</b> <?php echo htmlspecialchars($row['name_of_producer']); ?></p>
                        <p><b>Date of Production:</b> <?php echo htmlspecialchars($row['date_of_production']); ?></p>
                        <p><b>Copyright:</b> <?php echo htmlspecialchars($row['copyright_notice']); ?></p>
                        <p><b>Dewey Decimal Classification:</b> <?php echo htmlspecialchars($row['ddc_number']); ?></p>
                        <p><b>Dimensions:</b> <?php echo htmlspecialchars($row['dimensions']); ?></p>

                        <!-- Borrow button -->
                        <button class="borrow_btn" 
                            onclick="borrowBook(
                                <?php echo $row['book_id']; ?>, 
                                '<?php echo addslashes($row['title']); ?>',
                                <?php echo (int)$row['carrier_type_term']; ?>,
                                <?php echo $maxBorrow; ?>
                            )">
                            Borrow
                        </button>



                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align:center;">No available books at the moment.</p>
            <?php endif; ?>
        </div>
    </div>

        <script>
        function borrowBook(bookId, title, availableCopies, maxBorrow) {
            if (availableCopies <= 0) {
                Swal.fire("Unavailable", "No copies left for this book.", "error");
                return;
            }

            // Restrict max borrow to the lower of available copies or max allowed per user
            let maxAllowed = Math.min(availableCopies, maxBorrow);

            Swal.fire({
                title: "Borrow \"" + title + "\"",
                text: "Enter the number of copies you want to borrow:",
                input: "number",
                inputAttributes: {
                    min: 1,
                    max: maxAllowed
                },
                inputPlaceholder: "Max: " + maxAllowed,
                showCancelButton: true,
                confirmButtonText: "Next",
                cancelButtonText: "Cancel",
                preConfirm: (value) => {
                    if (!value || value <= 0) {
                        Swal.showValidationMessage("Please enter a valid quantity");
                    } else if (value > maxAllowed) {
                        Swal.showValidationMessage("You can borrow up to " + maxAllowed + " copy/copies only");
                    }
                    return value;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    let quantity = result.value;

                    Swal.fire({
                        title: "Confirm Borrow",
                        text: "Do you want to borrow " + quantity + " copy/copies of \"" + title + "\"?",
                        icon: "question",
                        showCancelButton: true,
                        confirmButtonText: "Yes, Borrow",
                        cancelButtonText: "No"
                    }).then((confirmResult) => {
                        if (confirmResult.isConfirmed) {
                            fetch("admin_panel_component/User_borrow_book.php", {
                                method: "POST",
                                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                                body: "book_id=" + encodeURIComponent(bookId) + "&quantity=" + encodeURIComponent(quantity)
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.status === "success") {
                                    Swal.fire({
                                        icon: "success",
                                        title: "Request Sent!",
                                        text: data.message
                                    }).then(() => {
                                        window.location.href = "User_dashboard.php";
                                    });
                                } else {
                                    Swal.fire({
                                        icon: "error",
                                        title: "Oops...",
                                        text: data.message
                                    });
                                }
                            })
                            .catch(err => {
                                Swal.fire("Error", "Something went wrong.", "error");
                            });
                        }
                    });
                }
            });
        }

        </script>
</body>
</html>
