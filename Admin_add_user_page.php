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
</head>
<body>
    <div class="container">
        <div class="for_bg">
            <img src="img/background.jpg" alt="">
        </div>

         <div class="add_user_modal" id="add_user_modal">

        <?php require "admin_panel_component/add_user_logic.php"; ?>

            <form action="" method="post" enctype="multipart/form-data">
                <h1 style="margin-bottom: 15px; font-size: 25px; text-decoration: underline;">Add user</h1>

                <label for="fname">Fullname:</label>
                <input type="text" name="fname" id="fname" required autocomplete="new-password"
                    oninvalid="this.setCustomValidity('Please enter your full name')" 
                    oninput="this.setCustomValidity('')" placeholder="e.g., First M. Last">

                <label for="email">Email:</label>
                <input type="text" name="email" id="email" required autocomplete="new-password"
                    oninvalid="this.setCustomValidity('Please enter a valid email')" 
                    oninput="this.setCustomValidity('')" placeholder="e.g., juandelacruz@gmail.com">

                <label for="number">Contact number:</label>
                <input type="number" name="number" id="number" autocomplete="new-password"
                    oninvalid="this.setCustomValidity('Please enter your contact number')" 
                    oninput="this.setCustomValidity('')" placeholder="e.g., 09123456789">

            <label for="patron">User type:</label>
                <select name="user" id="user" required 
                    oninvalid="this.setCustomValidity('Please choose a user type')" 
                    oninput="this.setCustomValidity('')">
                    <option value="" disabled selected>Please choose a user type</option>
                    <option value="Student">Student</option>
                    <option value="Faculty">Faculty</option>
                    <option value="Staff">Staff</option>
                </select>

                <label for="department">Department:</label>
                <select name="department" id="department" required  
                    oninvalid="this.setCustomValidity('Please choose a department')" 
                    oninput="this.setCustomValidity('')">
                    <option value="" disabled selected>Please choose a department</option>
                    <option value="BSIT">BSIT</option>
                    <option value="BSED">BSED</option>
                    <option value="BEED">BEED</option>
                    <option value="BSBA">BSBA</option>
                    <option value="SP">SP</option>
                    <option value="Others">Others</option>
                </select>

                <label for="year">College year:</label>
                <select name="year" id="year" 
                    oninvalid="this.setCustomValidity('Please choose a your college year')" 
                    oninput="this.setCustomValidity('')">
                    <option value="" disabled selected>Please choose your college year</option>
                    <option value="1st year">1st year</option>
                    <option value="2nd year">2nd year</option>
                    <option value="3rd year">3rd year</option>
                    <option value="4th year">4th year</option>
                    <option value="Irregular">Irregular</option>
                </select>

                <label for="sf_id">Student or faculty ID:</label>
                <input type="text" name="sf_id" id="sf_id" required autocomplete="new-password"
                    oninvalid="this.setCustomValidity('Please add the student or faculty ID')" 
                    oninput="this.setCustomValidity('')" placeholder="e.g., 2024-00123 or FAC-00123">

                <label for="password">Password:</label>  
                <input type="text" name="password" id="password" required autocomplete="new-password"
                    oninvalid="this.setCustomValidity('Please enter your password')" 
                    oninput="this.setCustomValidity('')"> 
                    
                <label for="profile">Upload Profile Picture:</label>
                <input type="file" name="profile" id="profile" accept="image/*"
                    oninvalid="this.setCustomValidity('Please upload a profile picture')" 
                    oninput="this.setCustomValidity('')">

                <label>Or Take Profile Picture:</label>
                    <video id="cameraStream" autoplay playsinline width="200" height="150" style="border: 1px solid gray;"></video>
                    <button type="button" onclick="takePhoto()" style="margin: 10px 0; background-color: transparent; color: white; border:none;"><span style="color: green;" class="material-symbols-outlined">photo_camera</span></button>

                <canvas id="capturedImage" style="display:none; border: 1px solid gray; width:600px; height:480px;"></canvas>
                <button type="button" id="toggleCanvasBtn" style="margin-top: 5px; display:none; background-color:transparent; border:none;">
                    <span class="material-symbols-outlined" id="toggleCanvasIcon" >photo</span>
                </button>

                    <!-- Hidden input to hold the captured image data -->
                    <input type="hidden" name="captured_photo" id="captured_photo">

                <input type="hidden" name="date" id="registrationDate" value="<?= (new DateTime('now', new DateTimeZone('Asia/Manila')))->format('Y-m-d H:i:s') ?>" required>

                <div class="for_buttons">
                    <button type="submit" class="add_btn" style="background-color: blue; color: white; cursor: pointer;">Add user</button>
                    <a href="Admin_manage_user_all_user.php">Back</a>
                </div>
                
            </form>

        </div>


    </div>

<script>
    const video = document.getElementById('cameraStream');
    const canvas = document.getElementById('capturedImage');
    const capturedInput = document.getElementById('captured_photo');
    const toggleCanvasBtn = document.getElementById('toggleCanvasBtn');
    const toggleCanvasIcon = document.getElementById('toggleCanvasIcon');

    // Access camera
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => {
            video.srcObject = stream;
        })
        .catch(err => {
            console.error("Camera access denied:", err);
        });

    function takePhoto() {
        const context = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        context.drawImage(video, 0, 0, canvas.width, canvas.height);

        const dataURL = canvas.toDataURL('image/png');
        capturedInput.value = dataURL;

        // Show toggle button, hide canvas by default
        toggleCanvasBtn.style.display = 'inline-block';
        canvas.style.display = 'none';
        toggleCanvasIcon.textContent = 'photo';

        Swal.fire({
            icon: 'success',
            title: 'Captured!',
            text: 'Photo has been captured and saved.',
        });
    }

    toggleCanvasBtn.addEventListener('click', function () {
        if (canvas.style.display === 'none') {
            canvas.style.display = 'block';
            toggleCanvasIcon.textContent = 'motion_photos_off'; // icon for "Hide"
        } else {
            canvas.style.display = 'none';
            toggleCanvasIcon.textContent = 'photo'; // icon for "View"
        }
    });

    document.getElementById('profile').addEventListener('change', function () {
        canvas.style.display = 'none';
        toggleCanvasBtn.style.display = 'none';
        capturedInput.value = "";
    });
</script>



  
</body>
</html>


