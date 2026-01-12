<?php
require "database/config.php";

if (!isset($_GET['book_id'])) {
    echo "<script>
        alert('No book selected.');
        window.location.href = 'Admin_dashboard.php';
    </script>";
    exit;
}

$book_id = intval($_GET['book_id']);
$stmt = $con->prepare("SELECT * FROM books WHERE book_id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p>Book not found.</p>";
    exit;
}

$book = $result->fetch_assoc();
$stmt->close();
$con->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scc library</title>
    <link rel="stylesheet" href="css/first.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"/>
    <script src="js/prevent_back.js"></script>
    <script src="js/jQuery v3.7.1.js"></script>
    <link rel="stylesheet" href="css/admin.css">
    <script src="js/sweet_alert.js"></script>
    <link rel="stylesheet" href="css/admin_second.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <link rel="stylesheet" href="css/admin_third.css">
</head>

<body>
    <div class="container">
        <div class="for_bg">
            <img src="img/background.jpg" alt="">
        </div>

        <div class="book-preview-container">
            <div class="book-info-group">
                <a href="Admin_all_books_available.php" class="back-btn" title="Go Back">
                <span class="material-symbols-outlined">reply</span>
                </a>
                    <?php
                    $imagePath = !empty($book['book_image']) && file_exists("uploads/book_images/" . $book['book_image'])
                        ? "uploads/book_images/" . htmlspecialchars($book['book_image'], ENT_QUOTES, 'UTF-8')
                        : "uploads/book_images/default_book.png";
                    ?>

                    <img 
                        src="<?= $imagePath ?>" 
                        alt="Book Cover" 
                        id="previewBookImage"
                        style="max-width:200px; display:block; margin-bottom:10px; cursor:pointer;"
                        oncontextmenu="openBookImageMenu(event)"
                    >

                    <!-- Hidden input for upload -->
                    <input type="file" id="bookUploadInput" accept="image/*" style="display:none" onchange="handleBookImageUpload(event)">

                    <!-- Context Menu -->
                    <div id="bookImageContextMenu" style="
                        position: absolute;
                        display: none;
                        background: white;
                        border: 1px solid #ccc;
                        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
                        z-index: 9999;
                        font-family: sans-serif;
                        font-size: 14px;
                        color: black;
                    ">
                        <ul style="list-style: none; padding: 10px; margin: 0;">
                            <li style="cursor: pointer; padding: 5px;" onclick="document.getElementById('bookUploadInput').click(); closeBookContextMenu();">Upload Image</li>
                            <li style="cursor: pointer; padding: 5px;" onclick="openBookCameraModal(); closeBookContextMenu();">Take Picture</li>
                        </ul>
                    </div>

                    <script>
                    let bookCameraStream = null;

                    // Open menu INSIDE image box (centered)
                    function openBookImageMenu(event) {
                        event.preventDefault();
                        const menu = document.getElementById('bookImageContextMenu');
                        menu.style.display = 'block';
                        event.stopPropagation(); // Prevent immediate close
                        document.addEventListener('click', closeBookContextMenu);
                    }

                    function closeBookContextMenu() {
                        document.getElementById('bookImageContextMenu').style.display = 'none';
                        document.removeEventListener('click', closeBookContextMenu);
                    }


                    // Upload image handler
                    function handleBookImageUpload(event) {
                        const file = event.target.files[0];
                        if (!file) return;

                        const reader = new FileReader();
                        reader.onload = function (e) {
                            const imgData = e.target.result;
                            document.getElementById('previewBookImage').src = imgData;
                            saveBookImage(imgData);
                        };
                        reader.readAsDataURL(file);
                    }

                    // Camera modal
                    function openBookCameraModal() {
                        const modal = document.createElement('div');
                        modal.id = 'bookCameraModal';
                        modal.style.cssText = `
                            position:fixed; top:0; left:0; width:100vw; height:100vh;
                            background:rgba(0,0,0,0.8); display:flex; flex-direction:column;
                            justify-content:center; align-items:center; z-index:10000;
                        `;

                        modal.innerHTML = `
                            <video id="bookCameraPreview" autoplay style="max-width:90%; border: 5px solid white; border-radius: 10px;"></video>
                            <div style="margin-top:20px;">
                                <button onclick="takeBookSnapshot()" style="background-color:transparent; border:none; color:green;">
                                    <span class="material-symbols-outlined" style="font-size: 30px;">photo_camera</span>
                                </button>
                                <button onclick="closeBookCameraModal()" style="background-color:transparent; border:none; color:gray;">
                                    <span class="material-symbols-outlined" style="font-size: 30px;">hide_source</span>
                                </button>
                            </div>
                        `;

                        document.body.appendChild(modal);

                        const video = document.getElementById('bookCameraPreview');
                        navigator.mediaDevices.getUserMedia({ video: true })
                            .then(stream => {
                                bookCameraStream = stream;
                                video.srcObject = stream;
                            })
                            .catch(err => {
                                Swal.fire("Error", "Camera access denied: " + err, "error");
                                closeBookCameraModal();
                            });
                        }

                    function closeBookCameraModal() {
                        if (bookCameraStream) {
                            bookCameraStream.getTracks().forEach(track => track.stop());
                            bookCameraStream = null;
                        }
                        const modal = document.getElementById('bookCameraModal');
                        if (modal) modal.remove();
                    }

                    function takeBookSnapshot() {
                        const video = document.getElementById('bookCameraPreview');
                        const canvas = document.createElement('canvas');
                        canvas.width = video.videoWidth;
                        canvas.height = video.videoHeight;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(video, 0, 0);

                        const imgData = canvas.toDataURL('image/png');
                        document.getElementById('previewBookImage').src = imgData;
                        closeBookCameraModal();

                        saveBookImage(imgData);
                    }

                    // AJAX save image
                    function saveBookImage(base64Image) {
                        const bookId = <?= json_encode($book['book_id']) ?>;

                        fetch('admin_panel_component/Admin_update_book_image.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ book_id: bookId, image_data: base64Image })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire("Saved!", "Book image updated successfully.", "success");
                            } else {
                                Swal.fire("Error", "Failed to update book image.", "error");
                            }
                        })
                        .catch(() => {
                            Swal.fire("Error", "Could not connect to server.", "error");
                        });
                    }
                    </script>

                   <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const img = document.getElementById('previewBookImage');

                        img.addEventListener('dblclick', function () {
                            Swal.fire({
                                html: `
                                    <div style="position: relative; text-align: center; max-height: 90vh; overflow: hidden;">
                                        <!-- Close button -->
                                        <button id="closePreviewBtn" 
                                            style="position: absolute; top: 10px; right: 10px; background: rgba(0,0,0,0.6); color: white; border: none; font-size: 20px; padding: 5px 10px; border-radius: 5px; cursor: pointer; z-index: 999;">
                                            &times;
                                        </button>
                                        <div id="imageWrapper" 
                                            style="display:flex; justify-content:center; align-items:center; max-height:85vh; overflow:hidden; cursor: grab;">
                                            <img src="${img.src}" 
                                                alt="Full Book Cover" 
                                                style="max-width:100%; max-height:85vh;" 
                                                id="zoomableImage">
                                        </div>
                                    </div>
                                `,
                                showConfirmButton: false,
                                background: "transparent",
                                backdrop: "rgba(0,0,0,0.8)",
                                width: '95%',
                                padding: '0',
                            });

                            setTimeout(() => {
                                document.getElementById('closePreviewBtn').addEventListener('click', () => {
                                    Swal.close();
                                });

                                // Zoom + Pan
                                const zoomable = document.getElementById('zoomableImage');
                                const wrapper = document.getElementById('imageWrapper');
                                let scale = 1;
                                let isDragging = false;
                                let startX, startY, translateX = 0, translateY = 0;

                                // Zoom with wheel
                                zoomable.addEventListener('wheel', function(e) {
                                    e.preventDefault();
                                    if (e.deltaY < 0) {
                                        scale += 0.1;
                                    } else if (scale > 0.2) {
                                        scale -= 0.1;
                                    }
                                    zoomable.style.transform = `translate(${translateX}px, ${translateY}px) scale(${scale})`;
                                    zoomable.style.transformOrigin = "center center";
                                });

                                // Drag to move (pan)
                                wrapper.addEventListener('mousedown', function(e) {
                                    isDragging = true;
                                    startX = e.clientX - translateX;
                                    startY = e.clientY - translateY;
                                    wrapper.style.cursor = "grabbing";
                                });

                                wrapper.addEventListener('mouseup', function() {
                                    isDragging = false;
                                    wrapper.style.cursor = "grab";
                                });

                                wrapper.addEventListener('mouseleave', function() {
                                    isDragging = false;
                                    wrapper.style.cursor = "grab";
                                });

                                wrapper.addEventListener('mousemove', function(e) {
                                    if (!isDragging) return;
                                    translateX = e.clientX - startX;
                                    translateY = e.clientY - startY;
                                    zoomable.style.transform = `translate(${translateX}px, ${translateY}px) scale(${scale})`;
                                });
                            }, 200);
                        });
                    });
                    </script>




                    <div class="book-details">
                        <h2><?= htmlspecialchars($book['title']) ?></h2>
                        <p><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn']) ?></p>
                        <p><strong>ISSN:</strong> <?= htmlspecialchars($book['issn']) ?></p>
                        <p><strong>Classification No.:</strong> <?= htmlspecialchars($book['classification_number']) ?></p>
                        <p><strong>Item No.:</strong> <?= htmlspecialchars($book['item_number']) ?></p>
                        <p><strong>DDC No.:</strong> <?= htmlspecialchars($book['ddc_number']) ?></p>
                        <p><strong>Relator Term (Author):</strong> <?= htmlspecialchars($book['relator_term']) ?></p>
                        <p><strong>Corporate Name:</strong> <?= htmlspecialchars($book['corporate_name']) ?></p>
                        <p><strong>Edition:</strong> <?= htmlspecialchars($book['edition']) ?></p>
                        <p><strong>Place of Production:</strong> <?= htmlspecialchars($book['place_of_production']) ?></p>
                        <p><strong>Name of Producer:</strong> <?= htmlspecialchars($book['name_of_producer']) ?></p>
                        <p><strong>Date of Production:</strong> <?= htmlspecialchars($book['date_of_production']) ?></p>
                        <p><strong>Copyright Notice:</strong> <?= htmlspecialchars($book['copyright_notice']) ?></p>
                        <p><strong>Extent:</strong> <?= htmlspecialchars($book['extent']) ?> pages</p>
                        <p><strong>Dimensions:</strong> <?= htmlspecialchars($book['dimensions']) ?></p>
                        <p><strong>Content Type Term:</strong> <?= htmlspecialchars($book['content_type_term']) ?></p>
                        <p><strong>Media Type Term:</strong> <?= htmlspecialchars($book['media_type_term']) ?></p>
                        <p><strong>Carrier Type Term (Volume):</strong> <?= htmlspecialchars($book['carrier_type_term']) ?></p>
                        <p><strong>Series Statement:</strong> <?= htmlspecialchars($book['series_statement']) ?></p>
                        <p><strong>Personal Term:</strong> <?= htmlspecialchars($book['personal_term']) ?></p>
                        <p><strong>Topical Term:</strong> <?= htmlspecialchars($book['topical_term']) ?></p>
                        <p><strong>Uniform Title:</strong> <?= htmlspecialchars($book['uniform_title']) ?></p>
                        <p><strong>Status:</strong> <?= htmlspecialchars($book['status']) ?></p>
                        <?php
                        $date = new DateTime($book['date_added']);
                        $formatted = $date->format('M. d, Y h:ia');
                        ?>
                        <p><strong>Date Added:</strong> <?= $formatted ?></p>
                    
                </div>

               <div class="book-actions">
                    <!-- Edit -->
                    <button class="btn action-btn edit-btn" id="openEditModal" title="Edit Book" style="color: black;">
                        <span class="material-symbols-outlined">edit</span> 
                    </button>

                    <!-- Mark as Lost -->
                <button type="button" class="btn action-btn lost-btn" 
                    title="Mark as Lost" 
                    style="color: black;" 
                    onclick="markAsLost(<?= $book['book_id'] ?>, <?= $book['carrier_type_term'] ?>)">
                    <span class="material-symbols-outlined">report</span>
                </button>


                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                function markAsLost(bookId, maxQuantity) {
                    Swal.fire({
                        title: 'Mark as Lost',
                        text: 'Enter number of lost copies (Max: ' + maxQuantity + ')',
                        input: 'number',
                        inputAttributes: {
                            min: 1,
                            max: maxQuantity,
                            step: 1
                        },
                        showCancelButton: true,
                        confirmButtonText: 'lost',
                        preConfirm: (value) => {
                            if (!value || value < 1 || value > maxQuantity) {
                                Swal.showValidationMessage('Please enter a number between 1 and ' + maxQuantity);
                            }
                            return value;
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Create a hidden form and submit it
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = 'admin_panel_component/Admin_mark_lost_not_borrowed.php';

                            const bookIdInput = document.createElement('input');
                            bookIdInput.type = 'hidden';
                            bookIdInput.name = 'book_id';
                            bookIdInput.value = bookId;

                            const lostQuantityInput = document.createElement('input');
                            lostQuantityInput.type = 'hidden';
                            lostQuantityInput.name = 'lost_quantity';
                            lostQuantityInput.value = result.value;

                            form.appendChild(bookIdInput);
                            form.appendChild(lostQuantityInput);
                            document.body.appendChild(form);
                            form.submit();
                        }
                    });
                }
                </script>
  
                    <!-- Mark as Damaged -->
                    <button type="button" class="btn action-btn damage-btn" 
                        title="Mark as Damaged" 
                        style="color: black;" 
                        onclick="markAsDamaged(<?= $book['book_id'] ?>, <?= $book['carrier_type_term'] ?>)">
                        <span class="material-symbols-outlined">warning</span>
                    </button>

                    <script>
                    function markAsDamaged(bookId, maxQuantity) {
                        Swal.fire({
                            title: 'Damaged Book',
                            input: 'text',
                            inputLabel: 'Enter remarks (why it was damaged)',
                            inputPlaceholder: 'e.g., Torn pages, water damage...',
                            showCancelButton: true,
                            confirmButtonText: 'Next',
                            preConfirm: (remarks) => {
                                if (!remarks || remarks.trim() === '') {
                                    Swal.showValidationMessage('Remarks are required!');
                                    return false;
                                }
                                return remarks;
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                const remarks = result.value;

                                // Step 2: Ask for damaged quantity
                                Swal.fire({
                                    title: 'Number of Damaged Copies',
                                    text: 'Enter number of damaged copies (Max: ' + maxQuantity + ')',
                                    input: 'number',
                                    inputAttributes: {
                                        min: 1,
                                        max: maxQuantity,
                                        step: 1
                                    },
                                    showCancelButton: true,
                                    confirmButtonText: 'Mark as Damaged',
                                    preConfirm: (qty) => {
                                        if (!qty || qty < 1 || qty > maxQuantity) {
                                            Swal.showValidationMessage('Please enter a valid number between 1 and ' + maxQuantity);
                                            return false;
                                        }
                                        return qty;
                                    }
                                }).then((qtyResult) => {
                                    if (qtyResult.isConfirmed) {
                                        // Create hidden form and submit
                                        const form = document.createElement('form');
                                        form.method = 'POST';
                                        form.action = 'admin_panel_component/Admin_mark_damaged_not_borrowed.php';

                                        const bookIdInput = document.createElement('input');
                                        bookIdInput.type = 'hidden';
                                        bookIdInput.name = 'book_id';
                                        bookIdInput.value = bookId;

                                        const damagedQtyInput = document.createElement('input');
                                        damagedQtyInput.type = 'hidden';
                                        damagedQtyInput.name = 'damaged_quantity';
                                        damagedQtyInput.value = qtyResult.value;

                                        const remarksInput = document.createElement('input');
                                        remarksInput.type = 'hidden';
                                        remarksInput.name = 'remarks';
                                        remarksInput.value = remarks;

                                        form.appendChild(bookIdInput);
                                        form.appendChild(damagedQtyInput);
                                        form.appendChild(remarksInput);
                                        document.body.appendChild(form);
                                        form.submit();
                                    }
                                });
                            }
                        });
                    }
                    </script>


                    <!-- Mark as Archived -->
                    <button type="button" class="btn action-btn archive-btn" 
                        title="Mark as Archived" 
                        style="color: black;" 
                        onclick="markAsArchived(<?= $book['book_id'] ?>, <?= $book['carrier_type_term'] ?>)">
                        <span class="material-symbols-outlined">inventory_2</span> 
                    </button>

                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <script>
                    function markAsArchived(bookId, maxQuantity) {
                        Swal.fire({
                            title: 'Mark as Archived',
                            text: 'Enter number of copies to archive (Max: ' + maxQuantity + ')',
                            input: 'number',
                            inputAttributes: {
                                min: 1,
                                max: maxQuantity,
                                step: 1
                            },
                            showCancelButton: true,
                            confirmButtonText: 'Archive',
                            cancelButtonText: 'Cancel',
                            preConfirm: (value) => {
                                if (!value || value < 1 || value > maxQuantity) {
                                    Swal.showValidationMessage('Please enter a number between 1 and ' + maxQuantity);
                                }
                                return value;
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Create a hidden form and submit it
                                const form = document.createElement('form');
                                form.method = 'POST';
                                form.action = 'admin_panel_component/Admin_mark_archived_not_borrowed.php';

                                const bookIdInput = document.createElement('input');
                                bookIdInput.type = 'hidden';
                                bookIdInput.name = 'book_id';
                                bookIdInput.value = bookId;

                                const statusInput = document.createElement('input');
                                statusInput.type = 'hidden';
                                statusInput.name = 'status';
                                statusInput.value = 'Archived';

                                const archiveQuantityInput = document.createElement('input');
                                archiveQuantityInput.type = 'hidden';
                                archiveQuantityInput.name = 'archive_quantity';
                                archiveQuantityInput.value = result.value;

                                form.appendChild(bookIdInput);
                                form.appendChild(statusInput);
                                form.appendChild(archiveQuantityInput);
                                document.body.appendChild(form);
                                form.submit();
                            }
                        });
                    }
                    </script>

                    <!-- View Borrowing History -->
                    <button onclick="viewBookHistory(<?= $book['book_id'] ?>)" 
                            class="btn action-btn history-btn" 
                            title="View Borrowing History" 
                            style="color: black;">
                        <span class="material-symbols-outlined">history</span> 
                    </button>
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <script>
                    function viewBookHistory(bookId) {
                        fetch('admin_panel_component/Admin_book_history_fetch.php?book_id=' + bookId)
                            .then(response => response.json())
                            .then(data => {
                                if (!data || data.length === 0) {
                                    Swal.fire({   
                                        icon: 'info',
                                        title: 'No History Found',
                                        text: 'This book has no borrowing, lost, damaged, or archive history.'
                                    });
                                    return;
                                }

                                // Build history table
                                let historyHTML = `
                                <table border="1" style="width:100%; border-collapse: collapse; text-align:left; font-size:14px;">
                                    <thead>
                                        <tr style="background:#f0f0f0;">
                                            <th style="padding:6px;">Date</th>
                                            <th style="padding:6px;">Action</th>
                                            <th style="padding:6px;">User</th>
                                            <th style="padding:6px;">User Type</th>
                                            <th style="padding:6px;">Quantity</th>
                                            <th style="padding:6px;">Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                            `;

                            data.forEach(row => {
                                historyHTML += `
                                    <tr>
                                        <td style="padding:6px;">${row.date}</td>
                                        <td style="padding:6px;">${row.action}</td>
                                        <td style="padding:6px;">${row.user ?? 'N/A'}</td>
                                        <td style="padding:6px;">${row.user_type ?? 'N/A'}</td>
                                        <td style="padding:6px;">${row.quantity ?? '-'}</td>
                                        <td style="padding:6px;">${row.remarks ?? '-'}</td>
                                    </tr>
                                `;
                            });

                                historyHTML += "</tbody></table>";

                                Swal.fire({
                                    title: 'Book History',
                                    html: historyHTML,
                                    width: '70%',
                                    confirmButtonText: 'Close'
                                });
                            })
                            .catch(err => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Unable to fetch history.'
                                });
                                console.error(err);
                            });
                    }
                    </script>

                   <!-- Delete -->
                    <button type="button" class="btn action-btn delete-btn" 
                            title="Delete Book" style="color: black;"
                            onclick="confirmDelete(<?= $book['book_id'] ?>)">
                        <span class="material-symbols-outlined">delete</span> 
                    </button>
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <script>
                    function confirmDelete(bookId) {
                        fetch('admin_panel_component/check_book_status.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: 'book_id=' + bookId
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.borrowed) {
                                Swal.fire({
                                    title: 'Cannot Delete!',
                                    text: 'This book is currently borrowed and cannot be deleted.',
                                    icon: 'error',
                                    confirmButtonColor: '#3085d6'
                                });
                            } else {
                                Swal.fire({
                                    title: 'Are you sure?',
                                    text: "This book will be permanently deleted.",
                                    icon: 'warning',    
                                    showCancelButton: true,
                                    confirmButtonColor: '#d33',
                                    cancelButtonColor: '#3085d6',
                                    confirmButtonText: 'Yes, delete it!',
                                    cancelButtonText: 'Cancel'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        fetch('admin_panel_component/Admin_delete_book.php', {
                                            method: 'POST',
                                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                            body: 'book_id=' + bookId
                                        })
                                        .then(response => response.json())
                                        .then(res => {
                                            Swal.fire({
                                                icon: res.status === 'success' ? 'success' : 'error',
                                                title: res.status === 'success' ? 'Deleted!' : 'Error',
                                                text: res.message,
                                                confirmButtonColor: '#3085d6'
                                            }).then(() => {
                                                if (res.status === 'success') {
                                                    window.location.href = 'Admin_all_books_available.php';
                                                }
                                            });
                                        });
                                    }
                                });
                            }
                        });
                    }

                    </script>


                </div>



            </div>
        </div>
    </div>

    <!-- edit modal -->

    <div id="editBookModal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h2 style="text-align: center; margin-bottom: 30px;">Edit Book Info</h2>
            <form method="POST" action="admin_panel_component/Admin_update_book.php" enctype="multipart/form-data">
                <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">

                <label>Title:</label>
                <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>

                <label>ISBN:</label>
                <input type="text" name="isbn" value="<?= htmlspecialchars($book['isbn']) ?>">

                <label>ISSN:</label>
                <input type="text" name="issn" value="<?= htmlspecialchars($book['issn']) ?>">

                <label>Classification Number:</label>
                <input type="text" name="classification_number" value="<?= htmlspecialchars($book['classification_number']) ?>">

                <label>Item Number:</label>
                <input type="text" name="item_number" value="<?= htmlspecialchars($book['item_number']) ?>">

                <label>DDC Number:</label>
                <input type="text" name="ddc_number" value="<?= htmlspecialchars($book['ddc_number']) ?>">

                <label>Author (Relator Term):</label>
                <input type="text" name="relator_term" value="<?= htmlspecialchars($book['relator_term']) ?>">

                <label>Corporate Name:</label>
                <input type="text" name="corporate_name" value="<?= htmlspecialchars($book['corporate_name']) ?>">

                <label>Edition:</label>
                <input type="text" name="edition" value="<?= htmlspecialchars($book['edition']) ?>">

                <label>Place of Production:</label>
                <input type="text" name="place_of_production" value="<?= htmlspecialchars($book['place_of_production']) ?>">

                <label>Name of Producer:</label>
                <input type="text" name="name_of_producer" value="<?= htmlspecialchars($book['name_of_producer']) ?>">

                <label>Date of Production:</label>
                <input type="date" name="date_of_production" value="<?= htmlspecialchars($book['date_of_production']) ?>">

                <label>Copyright Notice:</label>
                <input type="text" name="copyright_notice" value="<?= htmlspecialchars($book['copyright_notice']) ?>">

                <label>Extent (No. of Pages):</label>
                <input type="text" name="extent" value="<?= htmlspecialchars($book['extent']) ?>">

                <label>Dimensions:</label>
                <input type="text" name="dimensions" value="<?= htmlspecialchars($book['dimensions']) ?>">

                <label>Content Type Term:</label>
                <input type="text" name="content_type_term" value="<?= htmlspecialchars($book['content_type_term']) ?>">

                <label>Media Type Term:</label>
                <input type="text" name="media_type_term" value="<?= htmlspecialchars($book['media_type_term']) ?>">

                <label>Carrier Type Term (Volume):</label>
                <input type="number" name="carrier_type_term" value="<?= htmlspecialchars($book['carrier_type_term']) ?>">

                <label>Series Statement:</label>
                <input type="text" name="series_statement" value="<?= htmlspecialchars($book['series_statement']) ?>">

                <label>Personal Term:</label>
                <input type="text" name="personal_term" value="<?= htmlspecialchars($book['personal_term']) ?>">

                <label>Topical Term:</label>
                <input type="text" name="topical_term" value="<?= htmlspecialchars($book['topical_term']) ?>">

                <label>Uniform Title:</label>
                <input type="text" name="uniform_title" value="<?= htmlspecialchars($book['uniform_title']) ?>">

                <label>Status:</label>
                <select name="status">
                    <option <?= $book['status'] == 'available' ? 'selected' : '' ?>>Available</option>
                    <option <?= $book['status'] == 'available for faculty/staff only' ? 'selected' : '' ?>>Available for faculty/staff only</option>
                    <option <?= $book['status'] == 'archived' ? 'selected' : '' ?>>Archived</option>
                </select>
                <button type="submit" class="btn save-btn">Save Changes</button>
            </form>

        </div>
    </div>


    <script>
        document.getElementById("openEditModal").addEventListener("click", function() {
            document.getElementById("editBookModal").style.display = "block";
        });

        document.getElementById("closeModal").addEventListener("click", function() {
            document.getElementById("editBookModal").style.display = "none";
        });

        window.addEventListener("click", function(event) {
            if (event.target === document.getElementById("editBookModal")) {
                document.getElementById("editBookModal").style.display = "none";
            }
        });
    </script>



</body>
</html>

