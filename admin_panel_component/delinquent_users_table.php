<?php
require "database/config.php";

// Handle bulk delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_selected']) && !empty($_POST['delete_ids'])) {
        $delete_ids = $_POST['delete_ids'];
        $placeholders = implode(',', array_fill(0, count($delete_ids), '?'));
        $stmt = $con->prepare("DELETE FROM users WHERE sf_id IN ($placeholders)");
        $types = str_repeat('s', count($delete_ids));
        $stmt->bind_param($types, ...$delete_ids);
        $stmt->execute();
        $stmt->close();

        echo "<script>
            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    text: 'Selected users have been deleted.'
                }).then(() => window.location.href = window.location.href);
            }, 100);
        </script>";
    }

    // Handle individual delete
    if (isset($_POST['delete_one'])) {
        $sf_id = $_POST['delete_one'];
        $stmt = $con->prepare("DELETE FROM users WHERE sf_id = ?");
        $stmt->bind_param("s", $sf_id);
        $stmt->execute();
        $stmt->close();

        echo "<script>
            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    text: 'User has been deleted.'
                }).then(() => window.location.href = window.location.href);
            }, 100);
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Delinquent Users</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<form id="deleteForm" method="POST">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="background-color: lightcoral;"><input type="checkbox" id="select_all" title="Select all"></th>
                    <th style="background-color: lightcoral;">Profile</th>
                    <th style="background-color: lightcoral;">Full name</th>
                    <th style="background-color: lightcoral;">User type</th>
                    <th style="background-color: lightcoral;">Email</th>
                    <th style="background-color: lightcoral;">Contact number</th>
                    <th style="background-color: lightcoral;">Student/faculty ID</th>
                    <th style="background-color: lightcoral;">Course/Dept.</th>
                    <th style="background-color: lightcoral;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $search = isset($_POST['search']) ? trim($_POST['search']) : '';
                if (!empty($search)) {
                    $query = "SELECT * FROM users WHERE status = 'delinquent' AND (fullname LIKE ? OR email LIKE ? OR sf_id LIKE ?)";
                    $stmt = $con->prepare($query);
                    $like = '%' . $search . '%';
                    $stmt->bind_param("sss", $like, $like, $like);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    // Fallback if no match
                    if ($result->num_rows === 0) {
                        $stmt = $con->prepare("SELECT * FROM users WHERE status = 'delinquent'");
                        $stmt->execute();
                        $result = $stmt->get_result();
                    }
                } else {
                    $stmt = $con->prepare("SELECT * FROM users WHERE status = 'delinquent'");
                    $stmt->execute();
                    $result = $stmt->get_result();
                }

                if ($result->num_rows > 0):
                    while ($user = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="btn"><input type="checkbox" name="delete_ids[]" value="<?= htmlspecialchars($user['sf_id']) ?>"></td>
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
                            <td><?= htmlspecialchars($user['contact_number']) ?></td>
                            <td style="font-weight: bold;"><?= htmlspecialchars($user['sf_id']) ?></td>
                            <td><?= htmlspecialchars($user['department']) ?></td>
                            <td class="action">
                                <a href="Admin_user_preview.php?id=<?= urlencode($user['user_id']) ?>"><span class="material-symbols-outlined">pageview</span></a>
                                <button type="button" class="action-btn delete-single-btn" data-id="<?= htmlspecialchars($user['sf_id']) ?>" data-name="<?= htmlspecialchars($user['fullname']) ?>"><span class="material-symbols-outlined">delete_forever</span></button>
                            </td>
                        </tr>
                    <?php endwhile;
                else: ?>
                    <tr>
                        <td colspan="10" style="color: white; padding: 10px;">No delinquent users found in the database.</td>
                    </tr>
                <?php endif; 

                $stmt->close();
                $con->close();
                ?>
            </tbody>
        </table>
    </div>

    <button type="button" id="deleteSelectedBtn" class="delete_selected"><span class="material-symbols-outlined">delete_sweep</span></button>
    <input type="hidden" name="delete_selected" value="1">
</form>


<script>
    // Select all checkboxes
    document.getElementById('select_all').addEventListener('change', function () {
        const checkboxes = document.querySelectorAll('input[name="delete_ids[]"]');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });

    // Delete selected users
    document.getElementById('deleteSelectedBtn').addEventListener('click', function () {
        const selected = document.querySelectorAll('input[name="delete_ids[]"]:checked');
        if (selected.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Selection',
                text: 'Please select at least one user to delete.'
            });
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            text: `Delete ${selected.length} selected user(s)?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete!',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm').submit();
            }
        });
    });

    // Delete individual user
    document.querySelectorAll('.delete-single-btn').forEach(button => {
        button.addEventListener('click', function () {
            const sf_id = this.getAttribute('data-id');
            const full_name = this.getAttribute('data-name');
            Swal.fire({
                title: 'Are you sure?',
                text: `Delete user ${full_name}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete!',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'delete_one';
                    input.value = sf_id;
                    form.appendChild(input);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });
</script>

</body>
</html>
