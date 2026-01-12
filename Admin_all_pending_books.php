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
                <li style="background-color: #007bff;"><a href="">Pending</a></li>
                <li><a href="Admin_all_books_borrowed.php">Borrowed</a></li>
                <li><a href="Admin_all_books_overdue.php">Overdue</a></li>
                <li><a href="Admin_all_books_lost.php">Lost</a></li>
                <li><a href="Admin_all_books_damaged.php">Damaged</a></li>
                <li><a href="Admin_all_books_archived.php">Archived</a></li>
            </ul>
        </div>

        <div class="book_buttom">
            <div class="book_add">
                <form action="" method="post">
                    <input type="text" name="search_pending" placeholder="Search pending request...">
                    <button type="submit"><span class="material-symbols-outlined">document_search</span></button>
                </form>

                <!-- 📥 Download Pending Requests -->
                <a href="#" id="downloadPendingBooks"><span class="material-symbols-outlined">download</span></a>

                <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                document.getElementById('downloadPendingBooks').addEventListener('click', function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Download Pending Requests?',
                        text: "All pending book requests will be downloaded.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, download',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch('admin_panel_component/Admin_download_pending_books.php')
                                .then(async (response) => {
                                    const contentType = response.headers.get("content-type");

                                    if (contentType && contentType.includes("application/json")) {
                                        const data = await response.json();
                                        Swal.fire({
                                            icon: 'info',
                                            title: 'No Data Found',
                                            text: data.message
                                        });
                                    } else {
                                        response.blob().then(blob => {
                                            const url = window.URL.createObjectURL(blob);
                                            const a = document.createElement("a");
                                            a.href = url;
                                            a.download = "pending_books_" + new Date().toISOString().slice(0,10) + ".csv";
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
            $search = trim($_POST['search_pending'] ?? "");

            $query = "
                SELECT 
                    br.borrow_id, 
                    b.*, 
                    br.borrow_date, 
                    br.quantity AS pending_quantity, 
                    u.fullname, 
                    u.email, 
                    u.sf_id, 
                    u.user_type
                FROM borrower br
                JOIN books b ON br.book_id = b.book_id
                JOIN users u ON br.user_id = u.user_id
                WHERE br.status = 'pending'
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
                        <div class="book_card" style="position: relative;">


                            <!-- Delete Button -->
                            <button class="deleteBtn" 
                                    data-id="<?= $book['borrow_id'] ?>" 
                                    style="
                                        position: absolute; 
                                        top: 10px; 
                                        right: 100px; 
                                        background-color: #dc3545; 
                                        color: white; 
                                        border: none; 
                                        padding: 6px 12px; 
                                        border-radius: 5px; 
                                        cursor: pointer;
                                    ">
                                Reject
                            </button>

                            <!-- 📌 Borrow Button -->
                            <button class="borrowBtn" 
                                    data-id="<?= $book['borrow_id'] ?>" 
                                    data-qty="<?= $book['pending_quantity'] ?>" 
                                    style="
                                        position: absolute; 
                                        top: 10px; 
                                        right: 10px; 
                                        background-color: #28a745; 
                                        color: white; 
                                        border: none; 
                                        padding: 6px 12px; 
                                        border-radius: 5px; 
                                        cursor: pointer;
                                    ">
                                Approved
                            </button>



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
                            <p><strong>Request Date:</strong> 
                                <?= (new DateTime($book['borrow_date']))->format('M. j, Y \a\t g:ia') ?>
                            </p>

                            <p><strong>Requested Quantity:</strong> <?= htmlspecialchars($book['pending_quantity'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong>Status:</strong> 
                                <span class="status pending" style="
                                    color: orange; 
                                    font-weight: bold;
                                    border-radius: 5px;
                                    font-size: 14px;
                                    display: inline-block;
                                ">
                                    Pending
                                </span>
                            </p>
                        </div>
                    <?php endwhile; ?>

                </div>
            <?php else: ?>
                <p style="padding: 10px; color: white; text-align: center; margin-top: 50px;">No pending requests found.</p>
            <?php endif; ?>

            <?php $stmt->close(); $con->close(); ?>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.deleteBtn').forEach(button => {
    button.addEventListener('click', function () {
        let borrowId = this.getAttribute('data-id');

        Swal.fire({
            title: 'Reject Pending Request?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Reject it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('admin_panel_component/Admin_delete_pending_request.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'borrow_id=' + borrowId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Rejected!',
                            text: 'Pending request has been rejected.'
                        }).then(() => location.reload());
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                })
                .catch(() => {
                    Swal.fire('Error', 'Something went wrong!', 'error');
                });
            }
        });
    });
});

</script>

<script>
document.querySelectorAll('.borrowBtn').forEach(button => {
    button.addEventListener('click', function () {
        let borrowId = this.getAttribute('data-id');
        let requestedQty = parseInt(this.getAttribute('data-qty'));

        Swal.fire({
            title: 'Confirm Borrow',
            text: "Do you want to mark this request as borrowed?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Continue',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Enter Borrow Quantity',
                    input: 'number',
                    inputAttributes: {
                        min: 1,
                        max: requestedQty,
                        step: 1
                    },
                    inputValue: requestedQty, // default = requested quantity
                    showCancelButton: true,
                    confirmButtonText: 'Borrow',
                    cancelButtonText: 'Cancel',
                    preConfirm: (value) => {
                        if (!value || value < 1 || value > requestedQty) {
                            Swal.showValidationMessage(
                                `Please enter a number between 1 and ${requestedQty}`
                            );
                        }
                        return value;
                    }
                }).then((qtyResult) => {
                    if (qtyResult.isConfirmed) {
                        updateBorrowStatus(borrowId, 'borrowed', qtyResult.value);
                    }
                });
            }
        });
    });
});

function updateBorrowStatus(borrowId, status, quantity) {
    fetch('admin_panel_component/Admin_update_borrow_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'borrow_id=' + borrowId + '&status=' + status + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
        // 📌 Format return date
        const formattedReturnDate = new Date(data.return_date).toLocaleDateString('en-US', {
            month: 'short',
            day: '2-digit',
            year: 'numeric'
        });

        // 📌 Show return date confirmation
        Swal.fire({
            title: 'Set Return Date',
            text: 'Default return date is: ' + formattedReturnDate,
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Confirm',
            cancelButtonText: 'Change Date',
            input: 'date',
            inputValue: data.return_date,
            preConfirm: (value) => {
                return value || data.return_date;
            }
        }).then((dateResult) => {
                if (dateResult.isConfirmed) {
                    // Save with final return date
                    fetch('admin_panel_component/Admin_update_borrow_status.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: 'borrow_id=' + borrowId + '&status=' + status + '&quantity=' + quantity + '&return_date=' + dateResult.value
                    })
                    .then(r => r.json())
                    .then(d => {
                    if (d.success) {
                        // 📆 Format final return date
                        const formattedFinalDate = new Date(dateResult.value).toLocaleDateString('en-US', {
                            month: 'short',
                            day: '2-digit',
                            year: 'numeric'
                        });

                        Swal.fire({
                            icon: 'success',
                            title: 'Borrow Confirmed!',
                            text: `Book borrowed (${quantity} copies). Return by ${formattedFinalDate}`
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', d.message, 'error');
                    }
                });

                }
            });
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    })
    .catch(() => {
        Swal.fire('Error', 'Something went wrong!', 'error');
    });
}

</script>





<?php require "admin_panel_component/bottom_part.php"; ?>
