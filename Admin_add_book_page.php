<?php require "database/config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCC Library - Add Book</title>
    <link rel="stylesheet" href="css/first.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"/>
    <script src="js/prevent_back.js"></script>
    <script src="js/jQuery v3.7.1.js"></script>
    <script src="js/sweet_alert.js"></script>
</head>
<body>
<div class="container">
    <div class="for_bg">
        <img src="img/background.jpg" alt="">
    </div>

    <div class="add_user_modal" id="add_user_modal">
        
    <?php require "admin_panel_component/add_book_logic.php"; ?>

        <form action="" method="post" enctype="multipart/form-data">
            <h1 style="margin-bottom: 15px; font-size: 25px; text-decoration: underline;">Add Book</h1>

            <label>Title:</label>
            <input type="text" name="title" required autocomplete="new-password"
                placeholder="e.g., The Great Gatsby"
                oninvalid="this.setCustomValidity('Please enter the title')"
                oninput="this.setCustomValidity('')">

            <label>ISBN:</label>
            <input type="text" name="isbn" required autocomplete="new-password"
                placeholder="e.g., 9783161484100"
                oninvalid="this.setCustomValidity('Please enter the ISBN')"
                oninput="this.setCustomValidity('')">

            <label>ISSN:</label>
            <input type="text" name="issn" autocomplete="new-password"
                placeholder="e.g., 1234-5678">

            <label>Classification Number:</label>
            <input type="text" name="classification_number" required autocomplete="new-password"
                placeholder="e.g., 823/.912"
                oninvalid="this.setCustomValidity('Please enter classification number')"
                oninput="this.setCustomValidity('')">

            <label>Item Number:</label>
            <input type="text" name="item_number" required autocomplete="new-password"
                placeholder="e.g., GAT"
                oninvalid="this.setCustomValidity('Please enter item number')"
                oninput="this.setCustomValidity('')">

            <label>DDC Number:</label>
            <input type="text" name="ddc_number" required autocomplete="new-password"
                placeholder="e.g., 300">

            <label>Relator Term:</label>
            <input type="text" name="relator_term" placeholder="e.g., Author">

            <label>Corporate Name:</label>
            <input type="text" name="corporate_name" placeholder="e.g., Pearson Education">

            <label>Edition:</label>
            <input type="text" name="edition" required placeholder="e.g., 2nd Edition">

            <label>Place of Production:</label>
            <input type="text" name="place_of_production" required placeholder="e.g., New York">

            <label>Name of Producer:</label>
            <input type="text" name="name_of_producer" required placeholder="e.g., Scribner">

            <label>Date of Production:</label>
            <input type="text" name="date_of_production" required id="date_of_production" placeholder="e.g., 2004">

            <label>Copyright Notice:</label>
            <input type="text" name="copyright_notice" placeholder="e.g., © 2004">

            <label>Extent:</label>
            <input type="text" name="extent" placeholder="e.g., xvi, 180 pages">

            <label>Dimensions:</label>
            <input type="text" name="dimensions" required placeholder="e.g., 21 cm">

            <label>Content Type Term:</label>
            <input type="text" name="content_type_term" placeholder="e.g., text">

            <label>Media Type Term:</label>
            <input type="text" name="media_type_term" placeholder="e.g., unmediated">

            <label>Carrier Type Term:</label>
            <input type="text" name="carrier_type_term" required placeholder="e.g., volume">

            <label>Series Statement:</label>
            <input type="text" name="series_statement" placeholder="e.g., Penguin Classics">

            <label>Personal Term:</label>
            <input type="text" name="personal_term" required placeholder="e.g., Fitzgerald, F. Scott">

            <label>Topical Term:</label>
            <input type="text" name="topical_term" placeholder="e.g., American Literature">

            <label>Uniform Title:</label>
            <input type="text" name="uniform_title" required placeholder="e.g., The Great Gatsby">

            <label>Course Related:</label>
            <select name="related_course" style="width: 100%;
            padding: 8px;
            border-radius: 4px;" required>
                <option value="" disabled selected>Select Course</option>
                <option value="BSIT">BSIT</option>
                <option value="BSBA">BSBA</option>
                <option value="BSED">BSED</option>
                <option value="BEED">BEED</option>
                <option value="BSCRIM">BSCRIM</option>
            </select>


            <label>Status:</label>
            <select name="status" required oninvalid="this.setCustomValidity('Please select the status')" oninput="this.setCustomValidity('')">
                <option value="" disabled selected>Select status</option>
                <option value="available">Available</option>
                <option value="available for faculty/staff only">Available for faculty/staff only</option>
                <option value="archived">Archived</option>
            </select>

            <!-- <label>Date Added:</label> -->
            <input type="hidden" name="date_added" id="date_added" value="<?= (new DateTime('now', new DateTimeZone('Asia/Manila')))->format('Y-m-d H:i:s') ?>" required>

            <label>Book Image:</label>
            <input type="file" name="book_image" accept="image/*"
                oninvalid="this.setCustomValidity('Please upload a book image')"
                oninput="this.setCustomValidity('')">

            <label>Take Book Picture:</label>
            <video id="cameraStream" autoplay playsinline width="200" height="150" style="border: 1px solid gray;"></video>
            <button type="button" onclick="takePhoto()" style="margin: 10px 0; background-color: transparent; color: white; border:none;">
                <span style="color: green;" class="material-symbols-outlined">photo_camera</span>
            </button>

            <canvas id="capturedImage" style="display:none; border: 1px solid gray; width:600px; height:auto;"></canvas>
            <button type="button" id="toggleCanvasBtn" style="margin-top: 5px; display:none; background-color:transparent; border:none;">
                <span class="material-symbols-outlined" id="toggleCanvasIcon">photo</span>
            </button>

            <!-- Hidden input to hold the captured image data -->
            <input type="hidden" name="captured_book_photo" id="captured_book_photo">



            <div class="for_buttons">
                <button type="submit" class="add_btn" style="background-color: green; color: white; cursor: pointer;">Add Book</button>
                <a href="Admin_all_books_available.php">Back</a>
            </div>
        </form>

    </div>
</div>

<script>
    document.getElementById('date_of_production').addEventListener('blur', function () {
        const currentYear = new Date().getFullYear();
        const value = this.value.trim();

        if (value === '') return;

        const yearRangePattern = /^(\d{4})(-(\d{4}))?$/;
        const match = value.match(yearRangePattern);

        if (!match) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Format',
                text: 'Please enter the publication year in the format YYYY or YYYY-YYYY.',
            });
            this.value = '';
            return;
        }

        const startYear = parseInt(match[1]);
        const endYear = match[3] ? parseInt(match[3]) : null;

        if (startYear > currentYear || startYear < 1000) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Year',
                text: `The start year ${startYear} is invalid. Please enter a valid year.`,
            });
            this.value = '';
            return;
        }

        if (endYear !== null && (endYear > currentYear || endYear < startYear)) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Year Range',
                text: `The end year ${endYear} is invalid. It must not be in the future or before ${startYear}.`,
            });
            this.value = '';
            return;
        }
    });
</script>

<script>
    const video = document.getElementById('cameraStream');
    const canvas = document.getElementById('capturedImage');
    const capturedInput = document.getElementById('captured_book_photo');
    const toggleCanvasBtn = document.getElementById('toggleCanvasBtn');
    const toggleCanvasIcon = document.getElementById('toggleCanvasIcon');

    // Access camera
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => {
            video.srcObject = stream;
        })
        .catch(err => {
            console.error("Camera access denied:", err);
            Swal.fire({
                icon: 'error',
                title: 'Camera Error',
                text: 'Unable to access camera. Please allow camera permissions.'
            });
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
            text: 'Book photo has been captured and saved.',
        });
    }

    // Toggle preview
    toggleCanvasBtn.addEventListener('click', function () {
        if (canvas.style.display === 'none') {
            canvas.style.display = 'block';
            toggleCanvasIcon.textContent = 'motion_photos_off'; // Hide icon
        } else {
            canvas.style.display = 'none';
            toggleCanvasIcon.textContent = 'photo'; // Show icon
        }
    });

    // Reset captured photo if file input is used
    document.querySelector('input[name="book_image"]').addEventListener('change', function () {
        canvas.style.display = 'none';
        toggleCanvasBtn.style.display = 'none';
        capturedInput.value = "";
    });

</script>


</body>
</html>
