<?php
require "admin_panel_component/Top_nav_part.php";
require "database/config.php";
?>

<link rel="stylesheet" href="css/admin_second.css">

<div class="right">
    <div class="content">
        <div class="top">   
            <ul>
                <li><a href="Admin_all_books_available.php">Available</a></li>
                <li><a href="Admin_all_pending_books.php">Pending</a></li>
                <li><a href="Admin_all_books_borrowed.php">Borrowed</a></li>
                <li><a href="Admin_all_books_overdue.php">Overdue</a></li>
                <li style="background-color: #dc3545;"><a href="#">Lost</a></li>
                <li><a href="Admin_all_books_damaged.php">Damaged</a></li>
                <li><a href="Admin_all_books_archived.php">Archived</a></li>
            </ul>
        </div>

        <div class="book_buttom">  
            <div class="book_add">
                <form action="" method="post">
                    <input type="text" name="search_lost" placeholder="Search lost book...">
                    <button type="submit"><span class="material-symbols-outlined">document_search</span></button>
                </form>

               <!-- Download Lost Books Button -->
                <a href="#" id="downloadLostBooks"><span class="material-symbols-outlined">download</span></a>

                <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                document.getElementById('downloadLostBooks').addEventListener('click', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Download Lost Books?',
                        text: "All lost book data will be downloaded.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, download',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch('admin_panel_component/Admin_download_lost_books.php')
                                .then(async (response) => {
                                    const contentType = response.headers.get("content-type");

                                    if (contentType && contentType.includes("application/json")) {
                                        // ❌ Server returned JSON → No lost books
                                        const data = await response.json();
                                        Swal.fire({
                                            icon: 'info',
                                            title: 'No Data Found',
                                            text: data.message
                                        });
                                    } else {
                                        // ✅ Server returned CSV → download it
                                        response.blob().then(blob => {
                                            const url = window.URL.createObjectURL(blob);
                                            const a = document.createElement("a");
                                            a.href = url;
                                            a.download = "lost_books_" + new Date().toISOString().slice(0,10) + ".csv";
                                            document.body.appendChild(a);
                                            a.click();
                                            a.remove();
                                        });
                                    }
                                })
                                .catch(() => {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Something went wrong while downloading!'
                                    });
                                });
                        }
                    });
                });
                </script>



            </div>
        </div>

        <div class="cards">
            <?php
            $search = trim($_POST['search_lost'] ?? "");

            $query = "
                SELECT bc.*, b.*, u.fullname, u.sf_id, u.email, br.borrow_date, br.return_date, br.quantity, br.returned_quantity
                FROM book_condition bc
                JOIN books b ON bc.book_id = b.book_id
                LEFT JOIN users u ON bc.user_id = u.user_id
                LEFT JOIN borrower br ON bc.borrow_id = br.borrow_id
                WHERE bc.book_condition = 'Lost'
            ";

            if (!empty($search)) {
                $query .= " AND (
                    b.title LIKE CONCAT('%', ?, '%') OR
                    b.isbn LIKE CONCAT('%', ?, '%') OR
                    u.fullname LIKE CONCAT('%', ?, '%') OR
                    bc.remarks LIKE CONCAT('%', ?, '%')
                )";
            }

            $stmt = $con->prepare($query);

            if (!empty($search)) {
                $stmt->bind_param("ssss", $search, $search, $search, $search);
            }

            $stmt->execute();
            $result = $stmt->get_result();
            ?>

  
            <?php if ($result && $result->num_rows > 0): ?>
                <div class="book_cards">
                    <?php while ($book = $result->fetch_assoc()): ?>
                        <div class="book_card" style="position: relative;">
                        <!-- Found Button -->
                        <form method="post" action="admin_panel_component/Admin_mark_found.php" 
                            style="position: absolute; top: 10px; right: 10px;" 
                            class="found-button" onsubmit="return confirmMarkFound(event, <?= (int)$book['partial_quantity'] ?>)">
                            
                            <input type="hidden" name="condition_id" value="<?= $book['condition_id'] ?>">
                            <input type="hidden" name="found_quantity" value=""> <!-- will be set via JS -->

                            <button type="submit" title="Mark as Found" 
                                style="background-color: #28a745; color: white; border: none; border-radius: 4px; padding: 5px 10px; cursor: pointer;">
                                Found
                            </button>
                        </form>


                        <!-- SweetAlert2 script -->
                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                        <script>
                        function confirmMarkFound(event, maxQty) {
                            event.preventDefault(); // Stop default form submission

                            const form = event.target;

                            Swal.fire({ 
                                title: 'Mark Book as Found',
                                html: `
                                    <p>Enter how many book(s) were found (max: ${maxQty}):</p>
                                    <input type="number" id="foundQtyInput" class="swal2-input" min="1" max="${maxQty}" placeholder="Enter quantity">`,
                                icon: 'question',
                                showCancelButton: true,
                                confirmButtonText: 'Mark as Found',
                                preConfirm: () => {
                                    const qty = parseInt(document.getElementById('foundQtyInput').value);
                                    if (isNaN(qty) || qty < 1 || qty > maxQty) {
                                        Swal.showValidationMessage(`Please enter a valid number between 1 and ${maxQty}`);
                                        return false;
                                    }
                                    return qty;
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Set the quantity value into the hidden input before submitting
                                    form.querySelector('input[name="found_quantity"]').value = result.value;
                                    form.submit();
                                }
                            });

                            return false;
                        }
                        </script>




                            <?php
                            $imagePath = !empty($book['book_image']) && file_exists("uploads/book_images/" . $book['book_image'])
                                ? "uploads/book_images/" . htmlspecialchars($book['book_image'], ENT_QUOTES, 'UTF-8')
                                : "uploads/book_images/default_book.png";
                            ?>
                            <img src="<?= $imagePath ?>" alt="Book Cover" class="book_cover">

                            <h3><?= htmlspecialchars($book['title']) ?></h3>
                            <p><strong>Borrower:</strong> 
                                <?= $book['fullname'] 
                                    ? htmlspecialchars($book['fullname']) 
                                    : '<span style="color:#007bff; font-weight:bold;">Marked by Admin</span>' ?>
                            </p>
                            <br>
                            <p style="font-size: 14px;"><strong>School ID:</strong> <?= htmlspecialchars($book['sf_id'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p style="font-size: 14px;"><strong>Email:</strong> <?= htmlspecialchars($book['email'], ENT_QUOTES, 'UTF-8') ?></p>
                            <br>
                            <p><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn']) ?></p>
                            <p><strong>Classification No.:</strong> <?= htmlspecialchars($book['classification_number']) ?></p>
                            <p><strong>DDC No.:</strong> <?= htmlspecialchars($book['ddc_number']) ?></p>
                            <?php if ($book['user_id'] !== 0): ?>
                                <p><strong>Borrow Date:</strong> <?= (new DateTime($book['borrow_date']))->format('M. j, Y \a\t g:ia') ?></p>
                                <?php if (!empty($book['quantity']) && intval($book['quantity']) > 0): ?>
                                    <p><strong>Return Date:</strong> Partially borrowed</p>
                                <?php else: ?>
                                    <p><strong>Return Date:</strong> <?= (new DateTime($book['return_date']))->format('M. j, Y \a\t g:ia') ?></p>
                                <?php endif; ?>
                            <?php endif; ?>
                            <p><strong>Lost Quantity:</strong> <?= htmlspecialchars($book['partial_quantity']) ?></p>
                            <p><strong>Status:</strong> 
                                   <span class="status overdue" style="
                                    color: #dc3545; 
                                    font-weight: bold;  
                                    padding: 0px;
                                    border-radius: 5px;
                                    font-size: 14px;
                                    display: inline-block;
                                ">Lost</span>
                            </p>
                            <p><strong>Lost at:</strong> 
                                <?= !empty($book['updated_at']) 
                                    ? (new DateTime($book['updated_at']))->format('M. j, Y g:ia') 
                                    : 'N/A' ?>
                            </p>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p style="padding: 10px; color: white; text-align: center; margin-top: 50px;">No lost books found.</p>
            <?php endif; ?>

            <?php $stmt->close(); $con->close(); ?>
        </div>
    </div>
</div>

<?php require "admin_panel_component/bottom_part.php"; ?>
