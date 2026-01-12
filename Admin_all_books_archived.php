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
                <li><a href="Admin_all_books_lost.php">Lost</a></li>
                <li><a href="Admin_all_books_damaged.php">Damaged</a></li>
                <li style="background-color: gray;"><a href="#">Archived</a></li>
            </ul>
        </div>

        <div class="book_buttom">
            <div class="book_add">
                <form action="" method="post">
                    <input type="text" name="search_archived" placeholder="Search archived book...">
                    <button type="submit"><span class="material-symbols-outlined">document_search</span></button>
                </form>


                <a href="#" id="downloadArchivedBooks"><span class="material-symbols-outlined">download</span></a>

                <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                document.getElementById('downloadArchivedBooks').addEventListener('click', async function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: 'Download Archived Books?',
                        text: "All archived book data will be downloaded.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, download',
                        cancelButtonText: 'Cancel'
                    }).then(async (result) => {
                        if (result.isConfirmed) {
                            try {
                                const response = await fetch('admin_panel_component/Admin_download_archived_books.php');
                                const blob = await response.blob();

                                if (blob.size === 0) {
                                    Swal.fire({
                                        icon: 'info',
                                        title: 'No Archived Books',
                                        text: 'No archived books found!'
                                    });
                                } else {
                                    const url = window.URL.createObjectURL(blob);
                                    const a = document.createElement("a");
                                    a.href = url;
                                    a.download = "archived_books_" + new Date().toISOString().slice(0,10) + ".csv";
                                    document.body.appendChild(a);
                                    a.click();
                                    a.remove();
                                }
                            } catch {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Something went wrong while downloading!'
                                });
                            }
                        }
                    });
                });
                </script>




            </div>
        </div>

        <div class="cards">
            <?php
            $search = trim($_POST['search_archived'] ?? "");

            $query = "
                SELECT 
                    bc.condition_id,
                    b.book_id,
                    b.title,
                    b.isbn,
                    b.classification_number,
                    b.ddc_number,
                    b.book_image,
                    bc.partial_quantity,
                    bc.remarks,
                    bc.updated_at,
                    u.fullname,
                    b.status
                FROM book_condition bc
                JOIN books b ON bc.book_id = b.book_id
                LEFT JOIN users u ON bc.user_id = u.user_id
                WHERE bc.book_condition = 'Archived'

                UNION

                SELECT 
                    NULL AS condition_id,
                    b.book_id,
                    b.title,
                    b.isbn,
                    b.classification_number,
                    b.ddc_number,
                    b.book_image,
                    b.carrier_type_term AS partial_quantity, -- use stock qty
                    NULL AS remarks,
                    b.date_added AS updated_at,
                    NULL AS fullname,
                    b.status
                FROM books b
                WHERE b.status = 'Archived'
            ";


            if (!empty($search)) {
                $query .= " AND (
                    b.title LIKE CONCAT('%', ?, '%') OR
                    b.isbn LIKE CONCAT('%', ?, '%') OR
                    b.classification_number LIKE CONCAT('%', ?, '%') OR
                    b.ddc_number LIKE CONCAT('%', ?, '%') OR
                    u.fullname LIKE CONCAT('%', ?, '%') OR
                    bc.remarks LIKE CONCAT('%', ?, '%')
                )";
            }

            $stmt = $con->prepare($query);

            if (!empty($search)) {
                $stmt->bind_param("ssssss", $search, $search, $search, $search, $search, $search);
            }

            $stmt->execute();
            $result = $stmt->get_result();
            ?>

            <?php if ($result && $result->num_rows > 0): ?>
                <div class="book_cards">
                    <?php while ($book = $result->fetch_assoc()): ?>
                        <div class="book_card" style="position: relative;">
                        <?php
                        $imagePath = !empty($book['book_image']) && file_exists("uploads/book_images/" . $book['book_image'])
                            ? "uploads/book_images/" . htmlspecialchars($book['book_image'], ENT_QUOTES, 'UTF-8')
                            : "uploads/book_images/default_book.png";
                        ?>
                        
                        <!-- Unarchive Button -->
                        <?php if (!empty($book['condition_id'])): ?>
                            <!-- Case 1: Archived via book_condition (partial) -->
                            <form method="post" action="admin_panel_component/Admin_mark_unarchived.php" 
                                style="position: absolute; top: 10px; right: 10px;" 
                                class="unarchive-button" 
                                onsubmit="return confirmUnarchive(event, <?= (int)$book['partial_quantity'] ?>)">

                                <input type="hidden" name="condition_id" value="<?= $book['condition_id'] ?>"> 
                                <input type="hidden" name="unarchive_quantity" value=""> 

                                <button type="submit" title="Unarchive Book" 
                                    style="background-color: #28a745; color: white; border: none; border-radius: 4px; padding: 5px 10px; cursor: pointer;">
                                    Unarchive
                                </button>
                            </form>
                        <?php elseif (!empty($book['book_id']) && $book['status'] === 'Archived'): ?>
                            <!-- Case 2: Archived via books.status -->
                            <form method="post" action="admin_panel_component/Admin_mark_unarchived.php" 
                                style="position: absolute; top: 10px; right: 10px;" 
                                class="unarchive-button">

                                <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>"> 
                                <input type="hidden" name="direct_unarchive" value="1"> 

                                <button type="submit" title="Unarchive Book" 
                                    style="background-color: #28a745; color: white; border: none; border-radius: 4px; padding: 5px 10px; cursor: pointer;">
                                    Unarchive
                                </button>
                            </form>
                        <?php endif; ?>



                        <!-- SweetAlert2 script -->
                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                        <script>
                        function confirmUnarchive(event, maxQty) {
                            event.preventDefault(); // Stop default form submission

                            const form = event.target;

                            Swal.fire({
                                title: 'Unarchive Book',
                                html: `
                                    <p>Enter how many book(s) to unarchive (max: ${maxQty}):</p>
                                    <input type="number" id="unarchiveQtyInput" class="swal2-input" min="1" max="${maxQty}" placeholder="Enter quantity">`,
                                icon: 'question',
                                showCancelButton: true,
                                confirmButtonText: 'Unarchive',
                                preConfirm: () => {
                                    const qty = parseInt(document.getElementById('unarchiveQtyInput').value);
                                    if (isNaN(qty) || qty < 1 || qty > maxQty) {
                                        Swal.showValidationMessage(`Please enter a valid number between 1 and ${maxQty}`);
                                        return false;
                                    }
                                    return qty;
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Set the quantity value into the hidden input before submitting
                                    form.querySelector('input[name="unarchive_quantity"]').value = result.value;
                                    form.submit();
                                }
                            });

                            return false;
                        }
                        </script>


                        <img src="<?= $imagePath ?>" alt="Book Cover" class="book_cover">

                        <h3><?= htmlspecialchars($book['title']) ?></h3>
                        <p><strong>Archived By:</strong> 
                            <?php if (empty($book['user_id'])): ?>
                                <span style="color:#6c757d; font-weight:bold;">Marked by Admin</span>
                            <?php else: ?>
                                <?= htmlspecialchars($book['fullname']) ?>
                            <?php endif; ?>
                        </p>
                        <p><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn']) ?></p>
                        <p><strong>Classification No.:</strong> <?= htmlspecialchars($book['classification_number']) ?></p>
                        <p><strong>DDC No.:</strong> <?= htmlspecialchars($book['ddc_number']) ?></p>

                        <p><strong>Archived Quantity:</strong> <?= htmlspecialchars($book['partial_quantity']) ?></p>
                        <p><strong>Status:</strong> 
                                   <span class="status overdue" style="
                                    color: gray; 
                                    font-weight: bold;  
                                    padding: 0px;
                                    border-radius: 5px;
                                    font-size: 14px;
                                    display: inline-block;
                                ">Archived</span>
                        </p>
                        <p><strong>Archived at:</strong> 
                            <?= !empty($book['updated_at']) 
                                ? (new DateTime($book['updated_at']))->format('M. j, Y g:ia') 
                                : 'N/A' ?>
                        </p>
                    </div>

                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p style="padding: 10px; color: white; text-align: center; margin-top: 50px;">No archived books found.</p>
            <?php endif; ?>

            <?php $stmt->close(); $con->close(); ?>
        </div>
    </div>
</div>

<?php require "admin_panel_component/bottom_part.php"; ?>
