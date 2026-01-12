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
                <li style="background-color: #007bff;"><a href="">Borrowed</a></li>
                <li><a href="Admin_all_books_overdue.php">Overdue</a></li>
                <li><a href="Admin_all_books_lost.php">Lost</a></li>
                <li><a href="Admin_all_books_damaged.php">Damaged</a></li>
                <li><a href="Admin_all_books_archived.php">Archived</a></li>
            </ul>
        </div>

        <div class="book_buttom">
            <div class="book_add">
                <form action="" method="post">
                    <input type="text" name="search_borrowed" placeholder="Search borrowed book...">
                    <button type="submit"><span class="material-symbols-outlined">document_search</span></button>
                </form>

                  <!-- 📥 Download Borrowed Books -->
                    <a href="#" id="downloadBorrowedBooks"><span class="material-symbols-outlined">download</span></a>

                    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <script>
                    document.getElementById('downloadBorrowedBooks').addEventListener('click', function(e) {
                        e.preventDefault();

                        Swal.fire({
                            title: 'Download Borrowed Books?',
                            text: "All borrowed book data will be downloaded.",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Yes, download',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                fetch('admin_panel_component/Admin_download_borrowed_books.php')
                                    .then(async (response) => {
                                        const contentType = response.headers.get("content-type");

                                        if (contentType && contentType.includes("application/json")) {
                                            // ❌ Server returned JSON → No borrowed books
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
                                                a.download = "borrowed_books_" + new Date().toISOString().slice(0,10) + ".csv";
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
            $search = trim($_POST['search_borrowed'] ?? "");

            $query = "
                        SELECT br.borrow_id, b.*, br.borrow_date, br.return_date, br.quantity AS borrowed_quantity, 
                            u.fullname, u.user_type, u.sf_id, u.email
                        FROM borrower br
                        JOIN books b ON br.book_id = b.book_id
                        JOIN users u ON br.user_id = u.user_id
                        WHERE br.status = 'borrowed' 

                        AND (
                            br.return_date IS NULL 
                            OR br.return_date = '0000-00-00 00:00:00'
                            OR DATE(br.return_date) >= CURDATE()
                        )
                    ";


    
            if (!empty($search)) {
                $query .= " AND (
                    b.title LIKE CONCAT('%', ?, '%')
                    OR b.isbn LIKE CONCAT('%', ?, '%')
                    OR u.fullname LIKE CONCAT('%', ?, '%')
                    OR u.user_id LIKE CONCAT('%', ?, '%')
                )";
            }

            $stmt = $con->prepare($query);

            if (!empty($search)) {
                $stmt->bind_param('ssss', $search, $search, $search, $search);
            }

            $stmt->execute();
            $result = $stmt->get_result();
            ?>

            <?php if ($result && $result->num_rows > 0): ?>
                <div class="book_cards">
                    <?php while ($book = $result->fetch_assoc()): ?>
                        <div class="book_card">

                        <div class="card-actions">
                            <form method="post" action="admin_panel_component/Admin_mark_damaged.php" class="mark-damaged-form">
                                <input type="hidden" name="borrow_id" value="<?= htmlspecialchars($book['borrow_id']) ?>">
                                <input type="hidden" name="source" value="borrowed">
                                <button type="button" class="mark-damaged" data-borrowed="<?= htmlspecialchars($book['borrowed_quantity']) ?>">Damaged</button>

                            </form>

                            <!-- SweetAlert2 -->
                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script>
                            document.querySelectorAll('.mark-damaged').forEach(button => {
                                button.addEventListener('click', function () {
                                    const form = this.closest('form');
                                    const borrowedQty = parseInt(this.getAttribute('data-borrowed'), 10);

                                    // Step 1: Ask for remarks
                                    Swal.fire({
                                        title: 'Enter remarks for the damaged book(s)',
                                        input: 'text',
                                        inputPlaceholder: 'e.g. Torn pages, water damage...',
                                        inputLabel: 'Remarks',
                                        inputAttributes: {
                                            maxlength: 255
                                        },
                                        showCancelButton: true,
                                        confirmButtonText: 'Next',
                                        cancelButtonText: 'Cancel',
                                        preConfirm: (remarks) => {
                                            if (!remarks || remarks.trim() === '') {
                                                return Swal.showValidationMessage('Please enter a remark');
                                            }
                                            return remarks.trim();
                                        }
                                    }).then((remarkResult) => {
                                        if (remarkResult.isConfirmed) {
                                            const remarks = remarkResult.value;

                                            // Step 2: Ask for quantity
                                            Swal.fire({
                                                title: 'How many books are damaged?',
                                                input: 'number',
                                                inputAttributes: {
                                                    min: 1,
                                                    max: borrowedQty,
                                                    step: 1
                                                },
                                                inputLabel: `Max allowed: ${borrowedQty}`,
                                                inputPlaceholder: 'Enter number of damaged copies',
                                                showCancelButton: true,
                                                confirmButtonText: 'Next',
                                                cancelButtonText: 'Cancel',
                                                preConfirm: (value) => {
                                                    const qty = parseInt(value, 10);
                                                    if (!qty || qty <= 0) {
                                                        return Swal.showValidationMessage('Please enter a valid quantity');
                                                    }
                                                    if (qty > borrowedQty) {
                                                        return Swal.showValidationMessage(`You can only mark up to ${borrowedQty} as damaged`);
                                                    }
                                                    return qty;
                                                }
                                            }).then((qtyResult) => {
                                                if (qtyResult.isConfirmed) {
                                                    const quantity = qtyResult.value;

                                                    // Step 3: Final confirmation
                                                    Swal.fire({
                                                        title: 'Confirm Mark as Damaged?',
                                                        html: `Remarks: <strong>${remarks}</strong><br>Damaged Quantity: <strong>${quantity}</strong>`,
                                                        icon: 'warning',
                                                        showCancelButton: true,
                                                        confirmButtonText: 'Yes, mark it',
                                                        cancelButtonText: 'Cancel', 
                                                        confirmButtonColor: '#d33',
                                                        cancelButtonColor: '#3085d6'
                                                    }).then((confirmResult) => {
                                                        if (confirmResult.isConfirmed) {
                                                            // Add hidden inputs to form
                                                            const qtyInput = document.createElement('input');
                                                            qtyInput.type = 'hidden';
                                                            qtyInput.name = 'damaged_quantity';
                                                            qtyInput.value = quantity;
                                                            form.appendChild(qtyInput);

                                                            const remarksInput = document.createElement('input');
                                                            remarksInput.type = 'hidden';
                                                            remarksInput.name = 'remarks';
                                                            remarksInput.value = remarks;
                                                            form.appendChild(remarksInput);

                                                            form.submit();
                                                        }
                                                    });
                                                }
                                            });
                                        }
                                    });
                                });
                            });
                            </script>




                            <form method="post" action="admin_panel_component/Admin_mark_lost.php" style="display: inline;">
                                <input type="hidden" name="borrow_id" value="<?= htmlspecialchars($book['borrow_id']) ?>">
                                <input type="hidden" name="source" value="borrowed"> 
                                <button type="button" class="mark-lost" data-borrowed="<?= htmlspecialchars($book['borrowed_quantity']) ?>">Lost</button>
                            </form>


                            <!-- SweetAlert2 -->
                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                            <script>
                            document.querySelectorAll('.mark-lost').forEach(button => {
                                button.addEventListener('click', function () {
                                    const form = this.closest('form');
                                    const borrowedQuantity = parseInt(this.getAttribute('data-borrowed'));

                                    Swal.fire({
                                        title: 'How many books are lost?',
                                        input: 'number',
                                        inputAttributes: {
                                            min: 1,
                                            step: 1
                                        },
                                        inputLabel: 'Lost Quantity',
                                        inputPlaceholder: `Enter number of lost copies (Max: ${borrowedQuantity})`,
                                        showCancelButton: true,
                                        confirmButtonText: 'Next',
                                        cancelButtonText: 'Cancel',
                                        preConfirm: (value) => {
                                            if (!value || value <= 0) {
                                                Swal.showValidationMessage('Please enter a valid quantity');
                                            } else if (parseInt(value) > borrowedQuantity) {
                                                Swal.showValidationMessage(`You can't mark more than ${borrowedQuantity} as lost.`);
                                            }
                                            return value;
                                        }
                                    }).then((inputResult) => {
                                        if (inputResult.isConfirmed) {
                                            const quantity = inputResult.value;

                                            Swal.fire({
                                                title: 'Confirm Mark as Lost?',
                                                text: `You are about to mark ${quantity} book(s) as lost.`,
                                                icon: 'warning',
                                                showCancelButton: true,
                                                confirmButtonText: 'Yes, mark it',
                                                cancelButtonText: 'Cancel',
                                                confirmButtonColor: '#d33',
                                                cancelButtonColor: '#3085d6'
                                            }).then((confirmResult) => {
                                                if (confirmResult.isConfirmed) {
                                                    const quantityInput = document.createElement('input');
                                                    quantityInput.type = 'hidden';
                                                    quantityInput.name = 'lost_quantity';
                                                    quantityInput.value = quantity;
                                                    form.appendChild(quantityInput);

                                                    form.submit();  
                                                }
                                            });
                                        }
                                    });
                                });
                            });
                            </script>

                        </div>


                            <?php
                            $imagePath = !empty($book['book_image']) && file_exists("uploads/book_images/" . $book['book_image'])
                                ? "uploads/book_images/" . htmlspecialchars($book['book_image'], ENT_QUOTES, 'UTF-8')
                                : "uploads/book_images/default_book.png";
                            ?>
                            <img src="<?= $imagePath ?>" alt="Book Cover" class="book_cover">

                            <h3><?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><strong>Borrower:</strong> <?= htmlspecialchars($book['fullname'], ENT_QUOTES, 'UTF-8') ?></p>
                            <br>
                            <p style="font-size: 14px;"><strong>School ID:</strong> <?= htmlspecialchars($book['sf_id'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p style="font-size: 14px;"><strong>Email:</strong> <?= htmlspecialchars($book['email'], ENT_QUOTES, 'UTF-8') ?></p>
                            <br>
                            <p><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Classification No.:</strong> <?= htmlspecialchars($book['classification_number'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>DDC No.:</strong> <?= htmlspecialchars($book['ddc_number'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Borrow Date:</strong> 
                                <?= (new DateTime($book['borrow_date']))->format('M. j, Y \a\t g:ia') ?>
                            </p>
                            <p><strong>Return Date:</strong> 
                                <?php if (empty($book['return_date']) || $book['return_date'] === '0000-00-00 00:00:00'): ?>
                                    No return date
                                <?php else: ?>
                                    <?= (new DateTime($book['return_date']))->format('M. j, Y \a\t g:ia') ?>
                                <?php endif; ?>
                            </p>

                            <p><strong>Quantity:</strong> <?= htmlspecialchars($book['borrowed_quantity'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Status:</strong> 
                                <span class="status borrowed" style="
                                    color: <?= ($book['user_type'] === 'faculty') ? '#28a745' : '#007bff' ?>; 
                                    font-weight: bold;
                                    padding: 0px;
                                    border-radius: 5px;
                                    font-size: 14px;
                                    display: inline-block;
                                ">
                                    Borrowed
                                </span>
                            </p>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p style="padding: 10px; color: white; text-align: center; margin-top: 50px;">No borrowed books found.</p>
            <?php endif; ?>

            <?php $stmt->close(); $con->close(); ?>
        </div>
    </div>
</div>

<?php require "admin_panel_component/bottom_part.php"; ?>
