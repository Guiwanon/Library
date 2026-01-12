<?php require "admin_panel_component/Top_nav_part.php"; ?>
            <div class="right">
                <div class="content">

                    <div class="top">
                        <ul>
                            <li style="background-color: green;"><a href="#">Active</a></li>
                            <li><a href="Admin_manage_user_pending_user.php">Pending</a></li>
                            <li><a href="Admin_manage_user_delinquent_user.php">Delinquent</a></li>
                            <li><a href="Admin_manage_users_deactivate_users.php">Deactivated</a></li>
                            <li><a href="Admin_manage_rejected_user.php">Rejected</a></li>
                        </ul>
                    </div>
                    <div class="bottom">
                        <div class="for_add">
                            <form action="" method="post">
                                    <input type="text" name="search" placeholder="Search user...">
                                    <button type="submit"><span class="material-symbols-outlined">person_search</span></button>
                                </form> 
                            <div class="the_btn">
                                 <a href="Admin_add_user_page.php"><span class="material-symbols-outlined">person_add</span></a>
                                 <a href="#" id="downloadBtn"><span class="material-symbols-outlined">download</span></a>
                            </div>
                            
                            <script src="../js/sweet_alert.js"></script>
                            <script>
                            document.getElementById('downloadBtn').addEventListener('click', function(e) {
                                e.preventDefault(); // prevent default link click

                                Swal.fire({
                                    title: 'Download Active Users?',
                                    text: "This will download a spreadsheet of all active users.",
                                    icon: 'question',
                                    showCancelButton: true,
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Yes, download',
                                    cancelButtonText: 'Cancel'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.open('admin_panel_component/download_active_users.php', '_blank');
                                    }
                                });
                            });
                            </script>

                        </div>

                        <div class="for_table">
                            
                        <?php require "admin_panel_component/active_users_table.php"; ?>
                            
                        </div>

                    </div>

                </div>
            </div>
            <?php if (isset($_GET['status'])): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    let status = "<?= htmlspecialchars($_GET['status']) ?>";
                    let message = "";

                    if (status === "activated") {
                        message = "User has been activated successfully!";
                    } else if (status === "deactivated") {
                        message = "User has been deactivated successfully!";
                    }

                    if (message !== "") {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: message
                        });
                    }
                });
            </script>
            <?php endif; ?>

<?php require "admin_panel_component/bottom_part.php"; ?>