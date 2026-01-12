<?php require "admin_panel_component/Top_nav_part.php"; ?>
<link rel="stylesheet" href="css/admin_second.css">
<script src="js/sweet_alert.js"></script>

            <div class="right">
                <div class="content">

                    <div class="top">
                        <ul>
                            <li><a href="Admin_manage_user_all_user.php">Active</a></li>
                            <li style="background-color:orange;"><a href="#">Pending </a></li>
                            <li><a href="Admin_manage_user_delinquent_user.php">Delinquent</a></li>
                            <li><a href="Admin_manage_users_deactivate_users.php">Deactivated</a></li>
                            <li><a href="Admin_manage_rejected_user.php">Rejected</a></li>
                        </ul>
                    </div>

                      <div class="bottom">
                         <div class="bottom">
                            <div class="for_add">
                                <form action="" method="post">
                                        <input type="text" name="search" placeholder="Search...">
                                        <button type="submit"><span class="material-symbols-outlined">person_search</span></button>
                                </form>

                                 <div class="the_btn">
                                    <a href="#" id="downloadBtn"><span class="material-symbols-outlined">download</span></a>
                                </div>

                                <script src="../js/sweet_alert.js"></script>
                                <script>
                                document.getElementById('downloadBtn').addEventListener('click', function(e) {
                                    e.preventDefault(); // prevent default link click

                                    Swal.fire({
                                        title: 'Download pending Users?',
                                        text: "This will download a spreadsheet of all pending users.",
                                        icon: 'question',
                                        showCancelButton: true,
                                        confirmButtonColor: '#3085d6',
                                        cancelButtonColor: '#d33',
                                        confirmButtonText: 'Yes, download',
                                        cancelButtonText: 'Cancel'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.open('admin_panel_component/download_pending_users.php', '_blank');
                                        }
                                    });
                                });
                                </script>


                            </div>

                            <?php
                                require "database/config.php";

                                // Handle bulk actions
                                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                                    if (isset($_POST['bulk_action'], $_POST['selected_ids'])) {
                                        $action = $_POST['bulk_action'];
                                        $ids = $_POST['selected_ids'];

                                        $placeholders = implode(',', array_fill(0, count($ids), '?'));
                                        $types = str_repeat('s', count($ids));

                                        if ($action === 'approve' || $action === 'reject') {
                                            $status = $action === 'approve' ? 'active' : 'rejected';
                                            $sql = "UPDATE users SET status = ? WHERE sf_id IN ($placeholders)";
                                            $stmt = $con->prepare($sql);
                                            $stmt->bind_param('s' . $types, $status, ...$ids);
                                        } elseif ($action === 'delete') {
                                            $sql = "DELETE FROM users WHERE sf_id IN ($placeholders)";
                                            $stmt = $con->prepare($sql);
                                            $stmt->bind_param($types, ...$ids);
                                        }
                                        if ($stmt->execute()) {
                                            $_SESSION['bulk_message'] = ucfirst($action) . " successful!";
                                            header("Location: " . $_SERVER['PHP_SELF']);
                                            exit();
                                            
                                        } else {
                                            $_SESSION['bulk_message'] = "Something went wrong.";
                                        }
                                        $stmt->close();
                                    }

                                    // Individual action
                                    if (isset($_POST['sf_id'], $_POST['action'])) {
                                        $sf_id = $_POST['sf_id'];
                                        if ($_POST['action'] === 'approve' || $_POST['action'] === 'reject') {
                                            $status = $_POST['action'] === 'approve' ? 'active' : 'rejected';
                                            $stmt = $con->prepare("UPDATE users SET status = ? WHERE sf_id = ?");
                                            $stmt->bind_param("ss", $status, $sf_id);
                                            $stmt->execute();
                                            $stmt->close();
                                            $_SESSION['bulk_message'] = ucfirst($_POST['action']) . " successful!";
                                            header("Location: " . $_SERVER['PHP_SELF']);
                                            exit();
                                        }
                                    }
                                }
                            ?>  
                            <div class="for_table"> 
                              <form method="POST" id="deleteForm">
                                <div class="table-container">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th style="background-color: orange;"><input type="checkbox" id="select_all" title="Select all"></th>
                                                <th style="background-color: orange;">Profile</th>
                                                <th style="background-color: orange;">Full name</th>
                                                <th style="background-color: orange;">User type</th>   
                                                <th style="background-color: orange;">Email</th>
                                                <th style="background-color: orange;">Student/faculty ID</th>
                                                <th style="background-color: orange;">Course/Dept.</th>
                                                <th style="background-color: orange;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $search = isset($_POST['search']) ? trim($_POST['search']) : '';

                                            if (!empty($search)) {
                                                $query = "SELECT * FROM users WHERE status = 'pending' AND (fullname LIKE ? OR email LIKE ? OR sf_id LIKE ?)";
                                                $stmt = $con->prepare($query);
                                                $like = '%' . $search . '%';
                                                $stmt->bind_param("sss", $like, $like, $like);
                                                $stmt->execute();
                                                $result = $stmt->get_result();

                                                if ($result->num_rows === 0) {
                                                    $stmt = $con->prepare("SELECT * FROM users WHERE status = 'pending'");
                                                    $stmt->execute();
                                                    $result = $stmt->get_result();
                                                }
                                            } else {
                                                $stmt = $con->prepare("SELECT * FROM users WHERE status = 'pending'");
                                                $stmt->execute();
                                                $result = $stmt->get_result();
                                            }

                                            if ($result->num_rows > 0):
                                                while ($user = $result->fetch_assoc()): ?>
                                                    <tr>
                                                        <td><input type="checkbox" name="selected_ids[]" value="<?= htmlspecialchars($user['sf_id']) ?>"></td>
                                                        <td>
                                                            <?php
                                                            $customImage = 'uploads/user_profile/' . $user['profile_picture'];
                                                            $defaultImage = 'uploads/user_profile/default_user.png';

                                                            if (!empty($user['profile_picture']) && file_exists($customImage)): ?>
                                                                <img 
                                                                    src="<?= $customImage ?>" 
                                                                    style="width:70px; height:70px; object-fit:cover; border-radius:50%;">
                                                            <?php else: ?>
                                                                <img 
                                                                    src="<?= $defaultImage ?>" 
                                                                    alt="Default profile"
                                                                    style="width:70px; height:70px; object-fit:cover; border-radius:50%;">
                                                            <?php endif; ?>
                                                        </td>
                                                        <td style="font-weight: bold;"><?= htmlspecialchars($user['fullname']) ?></td>
                                                        <td><?= htmlspecialchars($user['user_type']) ?></td>
                                                        <td><?= htmlspecialchars($user['email']) ?></td>
                                                        <td style="font-weight: bold;"><?= htmlspecialchars($user['sf_id']) ?></td>
                                                        <td><?= htmlspecialchars($user['department']) ?></td>
                                                        <td>
                                                            <form method="post" style="display:inline;">
                                                                <input type="hidden" name="sf_id" value="<?= htmlspecialchars($user['sf_id']) ?>">
                                                                <a href="Admin_user_preview.php?id=<?= urlencode($user['user_id']) ?>"><span class="material-symbols-outlined">pageview</span></a>
                                                                <button type="submit" name="action" value="approve" title="Approve" style="background: transparent; border: none;">
                                                                    <span class="material-symbols-outlined" style="color: green; cursor: pointer;">how_to_reg</span>
                                                                </button>
                                                                <button type="submit" name="action" value="reject" title="Reject" style="background: transparent; border: none;">
                                                                    <span class="material-symbols-outlined" style="color: #ff1a1a; cursor: pointer;">computer_cancel</span>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endwhile;
                                            else: ?>
                                                <tr><td colspan="8" style="color: white; padding: 10px;">No pending users found.</td></tr>
                                            <?php endif;
                                            $stmt->close();
                                            ?>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="bulk-buttons" style="margin-top: 5px;">
                                    <button type="submit" name="bulk_action" value="approve" title="Approve Selected" class="approve" style="background-color: green; border: none; border-radius: 2px; width: 50px; cursor: pointer;">
                                        <span class="material-symbols-outlined">library_add_check</span>
                                    </button>
                                    <button type="submit" name="bulk_action" value="reject" title="Reject Selected" class="reject" style="background-color: orange; border: none; border-radius: 2px; width: 50px; cursor: pointer;">
                                        <span class="material-symbols-outlined">contract_delete</span>
                                    </button>
                                    <button type="submit" name="bulk_action" value="delete" title="Delete Selected" class="delete" style="background-color: red; border: none; border-radius: 2px; width: 50px; cursor: pointer;">
                                        <span class="material-symbols-outlined">delete_sweep</span>
                                    </button>
                                </div>
                            </form>


                            </div>

                    </div>

                </div>
            </div>

<script>
    // Select all checkboxes
    document.getElementById('select_all').addEventListener('change', function () {
        const checkboxes = document.querySelectorAll('input[name="selected_ids[]"]');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });

    // Alert for bulk message
    <?php if (isset($_SESSION['bulk_message'])): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '<?= $_SESSION['bulk_message'] ?>'
        });
        <?php unset($_SESSION['bulk_message']); ?>
    <?php endif; ?>

    // Handle bulk action confirmation
    const bulkForm = document.getElementById('deleteForm');
    const bulkButtons = document.querySelectorAll('.bulk-buttons button');

    bulkButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const action = this.value;
            const selected = document.querySelectorAll('input[name="selected_ids[]"]:checked');
            if (selected.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Selection',
                    text: 'Please select at least one user.'
                });
                return;
            }

            let actionText = action === 'approve' ? 'Approve' : action === 'reject' ? 'Reject' : 'Delete';
            let confirmColor = action === 'delete' ? '#d33' : (action === 'approve' ? '#28a745' : '#ffa500');

            Swal.fire({
                title: `Are you sure you want to ${actionText.toLowerCase()} selected user(s)?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: confirmColor,
                cancelButtonColor: '#3085d6',
                confirmButtonText: `Yes, ${actionText}`
            }).then((result) => {
                if (result.isConfirmed) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'bulk_action';
                    input.value = action;
                    bulkForm.appendChild(input);
                    bulkForm.submit();
                }
            });
        });
    });

    // Handle individual approve/reject with working form submission
    document.querySelectorAll('form[method="post"] button[name="action"]').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const action = this.value;
            const fullName = this.closest('tr').querySelector('td:nth-child(2)').innerText.trim();
            const sfId = this.closest('form').querySelector('input[name="sf_id"]').value;
            let actionText = action === 'approve' ? 'Approve' : 'Reject';
            let confirmColor = action === 'approve' ? '#28a745' : '#ffa500';

            Swal.fire({
                title: `${actionText} ${fullName}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: confirmColor,
                cancelButtonColor: '#3085d6',
                confirmButtonText: `Yes, ${actionText}`
            }).then((result) => {
                if (result.isConfirmed) {
                    // Create and submit a new form to avoid nested form issues
                    const tempForm = document.createElement('form');
                    tempForm.method = 'POST';
                    tempForm.style.display = 'none';

                    const idInput = document.createElement('input');
                    idInput.type = 'hidden';
                    idInput.name = 'sf_id';
                    idInput.value = sfId;

                    const actionInput = document.createElement('input');
                    actionInput.type = 'hidden';
                    actionInput.name = 'action';
                    actionInput.value = action;

                    tempForm.appendChild(idInput);
                    tempForm.appendChild(actionInput);
                    document.body.appendChild(tempForm);
                    tempForm.submit();
                }
            });
        });
    });

</script>


<?php require "admin_panel_component/bottom_part.php"; ?>