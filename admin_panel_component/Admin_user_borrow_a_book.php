<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="../img/logo.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scc library</title>
    <link rel="stylesheet" href="../css/first.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"/>
    <script src="../js/prevent_back.js"></script>
    <script src="../js/jQuery v3.7.1.js"></script>
    <link rel="stylesheet" href="../css/admin.css">
    <script src="../js/sweet_alert.js"></script>
    <link rel="stylesheet" href="../css/admin_second.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>

<body>  
<?php
    require '../database/config.php';
    $user_id = $_GET['id'] ?? null;

    $userType = "student"; // default
    if ($user_id) {
        $stmt = $con->prepare("SELECT user_type FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $userType = strtolower($row['user_type']);
        }
        $stmt->close();
    }
?>
<script>
    const userType = "<?= $userType ?>"; // "student", "faculty", "staff", etc.
</script>

<?php
    // ✅ Fetch student and faculty borrowing duration from DB
    $studentDuration = 3; // default fallback
    $facultyDuration = 7; // default fallback

    $result = mysqli_query($con, "SELECT student_barrowing_duration, faculty_barrowing_duration FROM settings LIMIT 1");
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $studentDuration = intval($row['student_barrowing_duration']);
        $facultyDuration = intval($row['faculty_barrowing_duration']);
    }
?>
<script>
    const studentBorrowDuration = <?= $studentDuration ?>; 
    const facultyBorrowDuration = <?= $facultyDuration ?>; 
</script>

    <div class="container">
        <div class="for_bg">
            <img src="../img/background.jpg" alt="">
        </div>

        <h2 style="text-align:center; margin-top:30px;">Select Books to Borrow</h2> 
        <!-- Search Bar -->
         <form method="POST" style="display: flex; justify-content: center; align-items: center; gap: 0px; margin-bottom: 0px;" class="borrow_search">
            <input type="text" name="book_search" placeholder="Search by title, author, accession number or ISBN..." value="<?= htmlspecialchars($_POST['book_search'] ?? '') ?>">
            <button type="submit" class="borrow-btn"><span class="material-symbols-outlined">search</span></button>
        </form>

        <form id="borrowForm" method="POST" action="../admin_panel_component/Admin_process_borrow.php" style="height: 100vh; display: flex; flex-direction: column;">
                <input type="hidden" name="user_id" value="<?= $_GET['id'] ?>">
                <input type="hidden" name="return_date" id="return_date">

               <!-- Header / Top Controls -->
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0px; background: transparent; z-index: 10;">
                    <!-- Action Buttons -->

                    <div style="display: flex; gap: 10px; justify-content: flex-end; align-items: center; width: 90%; padding: 10px 20px;">
                        <!-- Confirm Borrow Button -->
                        <button type="submit" class="action-button" title="Confirm Borrowing">
                            <span class="material-symbols-outlined">list_alt_check</span>
                        </button>

                        <!-- Go Back Button -->
                        <a href="../Admin_user_preview.php?id=<?= $_GET['id'] ?>" style="text-decoration: none;">
                            <button type="button" class="action-button danger" title="Back to User Profile">
                                <span class="material-symbols-outlined">reply</span>
                            </button>
                        </a>
                    </div>

                </div>

                <!-- Scrollable Books Area -->
                <div style="flex: 1; overflow-y: auto; padding: 20px;">

                    <div class="book-grid">
                        <?php
                            $search = trim($_POST['book_search'] ?? "");
                            if (!empty($search)) {
                                $stmt = $con->prepare("SELECT * FROM books WHERE (title LIKE CONCAT('%', ?, '%') OR relator_term LIKE CONCAT('%', ?, '%') OR isbn LIKE CONCAT('%', ?, '%') OR ddc_number LIKE CONCAT('%', ?, '%')) AND status = 'available' AND carrier_type_term > 0");
                                $stmt->bind_param("ssss", $search, $search, $search, $search);
                                $stmt->execute();
                                $result = $stmt->get_result();

                                if ($result->num_rows === 0) {
                                    $stmt->close();
                                    $stmt = $con->prepare("SELECT * FROM books WHERE status = 'available' AND carrier_type_term > 0");
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                }
                            } else {
                                $stmt = $con->prepare("SELECT * FROM books WHERE status = 'available' AND carrier_type_term > 0");
                                $stmt->execute();
                                $result = $stmt->get_result();
                            }

                            while ($book = $result->fetch_assoc()):
                                // Default image
                                $defaultImage = '../uploads/book_images/default_book.png';

                                // Path from DB
                                $bookImagePath = '../uploads/book_images/' . $book['book_image'];

                                // ✅ Check if value exists in DB and file exists on disk
                                if (!empty($book['book_image']) && file_exists($bookImagePath)) {
                                    $bookImage = $bookImagePath;
                                } else {
                                    $bookImage = $defaultImage;
                                }
                            ?>
                            <div class="book-card" style="color:white; position: relative;">
                                <!-- Checkbox -->
                                <div class="checkbox-wrapper" style="position: absolute; top: 8px; right: 8px;">
                                    <input type="checkbox" name="selected_books[]" value="<?= $book['book_id'] ?>" data-available="<?= $book['carrier_type_term'] ?>">
                                </div>

                                <!-- Cover -->
                                <img src="<?= $bookImage ?>" alt="Book Cover">

                                <!-- Title & Author -->
                                <div class="book-title"><?= htmlspecialchars($book['title']) ?></div>
                                <div class="author"><?= htmlspecialchars($book['relator_term']) ?></div>

                                <div class="book_other_info">
                                    <!-- Genre -->
                                    <div class="genre" style="font-size: 12px;">Edition: <?= htmlspecialchars($book['edition']) ?></div>

                                    <!-- Shelf & Cabinet -->
                                <div class="location" style="font-size: 12px; margin-bottom:10px;">
                                    ISBN: <?= htmlspecialchars($book['isbn']) ?> <br>
                                    Classification No.: <?= htmlspecialchars($book['classification_number']) ?><br>
                                    DDC No.: <?= htmlspecialchars($book['ddc_number']) ?>
                                </div>

                                </div>
                                
                                <!-- Availability & Quantity -->
                                <div style="font-size: 14px;">Volume: <?= $book['carrier_type_term'] ?></div>
                                <input
                                    type="number"
                                    name="quantities[<?= $book['book_id'] ?>]"
                                    class="quantity-input"
                                    min="0"
                                    max="<?= $book['carrier_type_term'] ?>"
                                    placeholder="0"
                                >
                            </div>

                         <?php endwhile; $stmt->close(); ?>
                    </div>
                </div>
            </form>


    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const form = document.getElementById('borrowForm');
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const selected = Array.from(document.querySelectorAll("input[name='selected_books[]']:checked"));
            if (selected.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Book Selected',
                    text: 'Please select at least one book to borrow.'
                });
                return;
            }

            let borrowData = [];
            let invalidInput = false;

            selected.forEach(input => {
                const bookCard = input.closest('.book-card');
                const title = bookCard.querySelector('.book-title').textContent.trim();
                const imageSrc = bookCard.querySelector('img').src;
                const quantityInput = bookCard.querySelector('.quantity-input');
                const qty = parseInt(quantityInput.value);
                const available = parseInt(input.getAttribute('data-available'));
                const bookId = input.value;

                if (isNaN(qty) || qty <= 0) {
                    invalidInput = true;
                    return;
                }

                borrowData.push({ bookId, title, image: imageSrc, qty, available });
            });

            if (invalidInput) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Quantity',
                    text: 'Please enter a valid quantity for all selected books.'
                });
                return;
            }

            showInteractiveConfirm(borrowData);

            function showInteractiveConfirm(data) {
                let modalContent = document.createElement('div');
                modalContent.style.textAlign = 'left';
                modalContent.innerHTML = `
                    <div id="bookList">${generateBookListHTML(data)}</div>
                    <div style="margin-top:20px;">
                        <label style="font-weight: bold;">Set Return Date:</label><br>
                        <input 
                            type="text" 
                            id="modal_return_date" 
                            class="swal2-input" 
                            placeholder="Select return date" 
                            style="display:block; width: 50%; margin-bottom:10px;" 
                            readonly>
                        <br><br>
                        ${userType !== "student" ? `
                            <label style="font-size: 14px;">
                                <input type="checkbox" id="no_return_checkbox" style="margin-right:5px;">
                                No return date (faculty/staff only)
                            </label>
                        ` : ""}
                    </div>
                `;

                Swal.fire({
                    icon: 'info',
                    title: 'Confirm Borrowing?',
                    html: modalContent,
                    showCancelButton: true,
                    confirmButtonText: 'Yes, borrow',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    width: 600,
                    didOpen: () => {
                        flatpickr("#modal_return_date", {
                            dateFormat: "Y-m-d",
                            altInput: true,
                            altFormat: "F j, Y"
                        });

                        const dateInput = document.getElementById('modal_return_date');
                        const today = new Date();

                        // ✅ Auto set duration based on user type
                        if (userType === "student") {
                            const returnDate = new Date(today.setDate(today.getDate() + studentBorrowDuration)); 
                            dateInput._flatpickr.setDate(returnDate);
                        } else if (userType === "faculty") {
                            const returnDate = new Date(today.setDate(today.getDate() + facultyBorrowDuration)); 
                            dateInput._flatpickr.setDate(returnDate);
                        }

                        // ✅ Handle "no return date" for non-students
                        const checkbox = document.getElementById('no_return_checkbox');
                        if (checkbox) {
                            checkbox.addEventListener('change', () => {
                                dateInput.disabled = checkbox.checked;
                            });
                        }

                        // ✅ Handle remove book button
                        document.querySelectorAll('.remove-book').forEach(btn => {
                            btn.addEventListener('click', function () {
                                const id = this.getAttribute('data-id');
                                const item = this.closest('.book-item');
                                item.remove();

                                // also uncheck the corresponding book in the main form
                                const checkbox = document.querySelector(`input[name='selected_books[]'][value='${id}']`);
                                if (checkbox) checkbox.checked = false;

                                // if no more books left, close the modal
                                if (document.querySelectorAll('.book-item').length === 0) {
                                    Swal.close();
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'No Book Selected',
                                        text: 'You removed all selected books.'
                                    });
                                }
                            });
                        });
                    }

                }).then(result => {
                    if (result.isConfirmed) {
                        const dateInput = document.getElementById('modal_return_date');
                        const checkbox = document.getElementById('no_return_checkbox');

                        if (userType === "student" && !dateInput.value) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Return Date Missing',
                                text: 'Students must have a return date.'
                            });
                            return;
                        }

                        document.getElementById('return_date').value = checkbox && checkbox.checked ? '' : dateInput.value;
                        form.submit();
                    }
                });
            }

            function generateBookListHTML(data) {
                return data.map(book => `
                    <div class="book-item" data-id="${book.bookId}" 
                         style="display:flex; align-items:center; margin-bottom:10px; gap:10px; border-bottom:1px solid #ccc; padding-bottom:8px;">
                        <img src="${book.image}" alt="${book.title}" 
                             style="width:50px; height:70px; object-fit:cover; border-radius:4px;">
                        <div style="flex-grow:1;">
                            <div style="font-weight:bold;">${book.title}</div>
                            <label style="font-size:14px;">Qty: 
                                <input type="number" class="edit-qty" value="${book.qty}" min="1" max="${book.available}" 
                                       style="width:60px; padding:2px 5px; margin-left:5px;">
                            </label>
                        </div>
                        <button type="button" class="remove-book" data-id="${book.bookId}" 
                                style="background:red; color:white; border:none; padding:2px 8px; border-radius:4px; cursor:pointer;">X</button>
                    </div>
                `).join('');
            }
        });
    });
</script>

    

</body>
</html>
