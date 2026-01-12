<?php require "admin_panel_component/Top_nav_part.php";
      require "database/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $book_id = intval($_POST['delete_id']);
    $volume_to_delete = intval($_POST['volume_count'] ?? 1);

    // Get current volume count
    $vol_stmt = $con->prepare("SELECT carrier_type_term FROM books WHERE book_id = ?");
    $vol_stmt->bind_param("i", $book_id);
    $vol_stmt->execute();
    $vol_stmt->bind_result($current_volume);
    $vol_stmt->fetch();
    $vol_stmt->close();

    if ($current_volume <= $volume_to_delete) {
        // Delete the entire row
        $del_stmt = $con->prepare("DELETE FROM books WHERE book_id = ?");
        $del_stmt->bind_param("i", $book_id);
        if ($del_stmt->execute()) {
            echo "<script>
                sessionStorage.setItem('delete_success', '1');
                location.replace(location.href);
            </script>";
            exit;
        } else {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: 'Something went wrong while deleting the book.'
                    });
                });
            </script>";
        }
        $del_stmt->close();
    } else {
        // Just update the volume count
        $new_volume = $current_volume - $volume_to_delete;
        $update_stmt = $con->prepare("UPDATE books SET carrier_type_term = ? WHERE book_id = ?");
        $update_stmt->bind_param("ii", $new_volume, $book_id);
        if ($update_stmt->execute()) {
            echo "<script>
                sessionStorage.setItem('delete_success', '1');
                location.replace(location.href);
            </script>";
            exit;
        } else {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: 'Failed to update volume count.'
                    });
                });
            </script>";
        }
        $update_stmt->close();
    }
}

?>

<link rel="stylesheet" href="css/admin_second.css">

            <div class="right">
                 <div class="content">

                    <div class="top">   
                        <ul>
                            <li style="background-color: green;"><a href="">Available</a></li>
                            <li><a href="Admin_all_pending_books.php">Pending</a></li>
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
                            <input type="text" name="new_book" placeholder="Search book...">

                            <!-- 📚 Book Category -->
                            <select name="book_category">
                                <option value="">All Categories</option>
                                <option value="BSIT">BSIT</option>
                                <option value="BSBA">BSBA</option>
                                <option value="BSED">BSED</option>
                                <option value="BEED">BEED</option>
                                <option value="BSCRIM">BSCRIM</option>
                            </select>

                            <button type="submit"><span class="material-symbols-outlined">document_search</span></button>
                        </form>
                        <a href="Admin_add_book_page.php"><span class="material-symbols-outlined">library_add</span></a>
                        <a href="#" id="uploadBooks"><span class="material-symbols-outlined">upload</span></a>
                        <input type="file" id="bookCSVFile" accept=".csv" style="display:none">

                        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                        <script>
                        document.getElementById('uploadBooks').addEventListener('click', function(e){
                            e.preventDefault();
                            document.getElementById('bookCSVFile').click();
                        });

                        document.getElementById('bookCSVFile').addEventListener('change', function(){
                            let file = this.files[0];
                            if(file){
                                let formData = new FormData();
                                formData.append('book_file', file);

                                fetch('admin_panel_component/Admin_upload_books.php', {
                                    method: 'POST',
                                    body: formData
                                })
                                .then(res => res.json())
                                .then(data => {
                                    if(data.success){
                                        Swal.fire('Success!', data.message, 'success').then(() => location.reload());
                                    } else {
                                        Swal.fire('Error!', data.message, 'error');
                                    }
                                })
                                .catch(err => {
                                    console.error(err);
                                    Swal.fire('Error!', 'Something went wrong', 'error');
                                });
                            }
                        });
                        </script>

                        <a href="#" id="downloadBooks"><span class="material-symbols-outlined">download</span></a>

                        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                        <script>
                        document.getElementById('downloadBooks').addEventListener('click', async function(e) {
                            e.preventDefault();

                            Swal.fire({
                                title: 'Download Available Books?',
                                text: "All available book data will be downloaded.",
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonText: 'Yes, download',
                                cancelButtonText: 'Cancel'
                            }).then(async (result) => {
                                if (result.isConfirmed) {
                                    try {
                                        const response = await fetch('admin_panel_component/Admin_download_books.php');
                                        const blob = await response.blob();

                                        if (blob.size === 0) {
                                            // ❌ No data → show SweetAlert
                                            Swal.fire({
                                                icon: 'info',
                                                title: 'No Available Books',
                                                text: 'No available books found!'
                                            });
                                        } else {
                                            // ✅ CSV available → download
                                            const url = window.URL.createObjectURL(blob);
                                            const a = document.createElement("a");
                                            a.href = url;
                                            a.download = "available_books_" + new Date().toISOString().slice(0,10) + ".csv";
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
                        $search   = trim($_POST['new_book'] ?? "");
                        $category = trim($_POST['book_category'] ?? "");

                        if (!empty($search)) {

                            $sql = "
                                SELECT * FROM books 
                                WHERE carrier_type_term IS NOT NULL 
                                AND carrier_type_term != '' 
                                AND carrier_type_term > 0
                                AND status != 'Archived'
                                AND (
                                    title LIKE CONCAT('%', ?, '%') 
                                    OR relator_term LIKE CONCAT('%', ?, '%')
                                    OR isbn LIKE CONCAT('%', ?, '%')
                                    OR ddc_number LIKE CONCAT('%', ?, '%')
                                )
                            ";

                            // 📚 category filter
                            if (!empty($category)) {
                                $sql .= " AND related_course = ?";
                            }

                            $stmt = $con->prepare($sql);

                            if (!empty($category)) {
                                $stmt->bind_param("sssss", $search, $search, $search, $search, $category);
                            } else {
                                $stmt->bind_param("ssss", $search, $search, $search, $search);
                            }

                            $stmt->execute();
                            $result = $stmt->get_result();

                            // 🔁 FALLBACK (kept)
                            if ($result->num_rows === 0) {
                                $stmt->close();

                                $sql = "
                                    SELECT * FROM books 
                                    WHERE carrier_type_term IS NOT NULL 
                                    AND carrier_type_term != '' 
                                    AND carrier_type_term > 0
                                    AND status != 'Archived'
                                ";

                                if (!empty($category)) {
                                    $sql .= " AND related_course = ?";
                                    $stmt = $con->prepare($sql);
                                    $stmt->bind_param("s", $category);
                                } else {
                                    $stmt = $con->prepare($sql);
                                }

                                $stmt->execute();
                                $result = $stmt->get_result();
                            }

                        } else {

                            $sql = "
                                SELECT * FROM books 
                                WHERE carrier_type_term IS NOT NULL 
                                AND carrier_type_term != '' 
                                AND carrier_type_term > 0
                                AND status != 'Archived'
                            ";

                            if (!empty($category)) {
                                $sql .= " AND related_course = ?";
                                $stmt = $con->prepare($sql);
                                $stmt->bind_param("s", $category);
                            } else {
                                $stmt = $con->prepare($sql);
                            }

                            $stmt->execute();
                            $result = $stmt->get_result();
                        }
                        ?>




                    <?php if ($result && $result->num_rows > 0): ?>
                        <div class="book_cards">
                            <?php while ($book = $result->fetch_assoc()): ?>
                                <a href="Admin_book_preview.php?book_id=<?= $book['book_id'] ?>">
                                    <div class="book_card" style="position: relative;">
                                        <!-- Delete Button -->
                                        <form class="delete_form" method="POST" data-volume="<?= htmlspecialchars($book['carrier_type_term'], ENT_QUOTES, 'UTF-8') ?>" style="position: absolute; top: 8px; right: 8px;">
                                            <input type="hidden" name="delete_id" value="<?= htmlspecialchars($book['book_id'], ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="delete_btn" style=" padding: 0; margin: 0; border: none; cursor: pointer; color: red; background-color: white; border-radius: 2px; " title="Delete Book">
                                                <span style="font-size: 25px;" class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>

                                        <?php
                                            $date = new DateTime($book['date_added']);
                                            echo $date->format('M. d, Y h:ia');
                                        ?>

                                        <!-- Book Image -->
                                        <?php
                                        $imagePath = !empty($book['book_image']) && file_exists("uploads/book_images/" . $book['book_image'])
                                            ? "uploads/book_images/" . htmlspecialchars($book['book_image'], ENT_QUOTES, 'UTF-8')
                                            : "uploads/book_images/default_book.png";
                                        ?>
                                        <img src="<?= $imagePath ?>" alt="Book Cover" class="book_cover">

                                        <!-- Book Info -->
                                        <h3><?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                        <p><strong>Author:</strong> <?= htmlspecialchars($book['relator_term'], ENT_QUOTES, 'UTF-8') ?></p>
                                        <p><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn'], ENT_QUOTES, 'UTF-8') ?></p>
                                        <p><strong>Classification No.:</strong> <?= htmlspecialchars($book['classification_number'], ENT_QUOTES, 'UTF-8') ?></p>
                                        <p><strong>DDC No.:</strong> <?= htmlspecialchars($book['ddc_number'], ENT_QUOTES, 'UTF-8') ?></p>
                                        <p><strong>Volume.:</strong> <?= htmlspecialchars($book['carrier_type_term'], ENT_QUOTES, 'UTF-8') ?></p>
                                        <p><strong>Status:</strong> 
                                            <?php
                                                $status = strtolower(trim($book['status']));
                                                if ($status === 'available') {
                                                    $displayStatus = 'Available';
                                                } elseif ($status === 'available for faculty/staff only') {
                                                    $displayStatus = 'Available for faculty/staff only';
                                                } else {
                                                    $displayStatus = ucfirst($book['status']); // fallback
                                                }
                                            ?>
                                            <span class="status overdue" style="
                                                color: green; 
                                                font-weight: bold;  
                                                padding: 0px;
                                                border-radius: 5px;
                                                font-size: 14px;
                                                display: inline-block;
                                            ">
                                                <?= htmlspecialchars($displayStatus, ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </p>

                                    </div>  
                                </a>


                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <p style="padding: 10px; color: white; text-align: center; margin-top: 50px;">No books found in the database.</p>
                    <?php endif;

                    $stmt->close(); 
                    $con->close();
                    ?>
                </div>

                </div>

            </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Confirmation before deleting
    document.querySelectorAll('.delete_form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const volume = form.getAttribute('data-volume') || 'Unknown';

            // ✅ Check if volume is a valid number
            if (!/^\d+$/.test(volume)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Volume Data',
                    text: 'This book has invalid volume information.'
                });
                return;
            }

            // ✅ Block deletion if only one copy left
            if (parseInt(volume) <= 1) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Cannot Delete',
                    text: 'This is the last copy of the book. You cannot delete it entirely.'
                });
                return; // ❌ stop further execution
            }

            // ✅ Proceed with delete confirmation for multiple volumes
            Swal.fire({
                title: 'Are you sure?',
                html: `
                    <p>This will reduce the number of available copies.</p>
                    <p><strong>Current Volume:</strong> ${volume}</p>
                    <label for="volumeCount">How many volumes to delete?</label>
                    <input id="volumeCount" type="number" min="1" max="${parseInt(volume) - 1}" value="1" class="swal2-input" style="width: 100px;">
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                preConfirm: () => {
                    const input = document.getElementById('volumeCount');
                    const val = parseInt(input.value);
                    const min = parseInt(input.min);
                    const max = parseInt(input.max);

                    if (isNaN(val) || val < min || val > max) {
                        Swal.showValidationMessage(
                            `⚠ Please enter a number between ${min} and ${max}`
                        );
                        return false;
                    }
                    return val; // ✅ Send back valid value
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const volumeCount = result.value; // ✅ validated value

                    const hiddenVolume = document.createElement('input');
                    hiddenVolume.type = 'hidden';
                    hiddenVolume.name = 'volume_count';
                    hiddenVolume.value = volumeCount;
                    form.appendChild(hiddenVolume);

                    form.submit();
                }
            });

        });
    });

    // ✅ Show success after deletion if flagged in sessionStorage
    if (sessionStorage.getItem('delete_success') === '1') {
        Swal.fire({
            icon: 'success',
            title: 'Updated!',
            text: 'Book volume has been updated successfully.'
        });
        sessionStorage.removeItem('delete_success');
    }
});
</script>

<?php require "admin_panel_component/bottom_part.php"; ?>
