<?php
require "../database/config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['book_id'])) {
    $book_id = intval($_POST['book_id']);

    // Collect and sanitize inputs
    $title = trim($_POST['title']);
    $isbn = trim($_POST['isbn']);
    $issn = trim($_POST['issn']);
    $classification_number = trim($_POST['classification_number']);
    $item_number = trim($_POST['item_number']);
    $ddc_number = trim($_POST['ddc_number']);
    $relator_term = trim($_POST['relator_term']);
    $corporate_name = trim($_POST['corporate_name']);
    $edition = trim($_POST['edition']);
    $place_of_production = trim($_POST['place_of_production']);
    $name_of_producer = trim($_POST['name_of_producer']);
    $date_of_production = trim($_POST['date_of_production']);
    $copyright_notice = trim($_POST['copyright_notice']);
    $extent = trim($_POST['extent']);
    $dimensions = trim($_POST['dimensions']);
    $content_type_term = trim($_POST['content_type_term']);
    $media_type_term = trim($_POST['media_type_term']);
    $carrier_type_term = trim($_POST['carrier_type_term']);
    $series_statement = trim($_POST['series_statement']);
    $personal_term = trim($_POST['personal_term']);
    $topical_term = trim($_POST['topical_term']);
    $uniform_title = trim($_POST['uniform_title']);
    $status = trim($_POST['status']);

    // Fetch original data
    $stmt = $con->prepare("SELECT 
        title, isbn, issn, classification_number, item_number, ddc_number, 
        relator_term, corporate_name, edition, place_of_production, name_of_producer, 
        date_of_production, copyright_notice, extent, dimensions, 
        content_type_term, media_type_term, carrier_type_term, 
        series_statement, personal_term, topical_term, uniform_title, status 
        FROM books WHERE book_id = ?");

    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $stmt->bind_result(
        $orig_title, $orig_isbn, $orig_issn, $orig_class, $orig_item, $orig_ddc, 
        $orig_relator, $orig_corp, $orig_ed, $orig_place, $orig_producer, 
        $orig_date, $orig_copyright, $orig_extent, $orig_dim, 
        $orig_content, $orig_media, $orig_carrier, 
        $orig_series, $orig_personal, $orig_topical, $orig_uniform, $orig_status
    );
    $stmt->fetch();
    $stmt->close();

    $is_same = (
        $title === $orig_title &&
        $isbn === $orig_isbn &&
        $issn === $orig_issn &&
        $classification_number === $orig_class &&
        $item_number === $orig_item &&
        $ddc_number === $orig_ddc &&
        $relator_term === $orig_relator &&
        $corporate_name === $orig_corp &&
        $edition === $orig_ed &&
        $place_of_production === $orig_place &&
        $name_of_producer === $orig_producer &&
        $date_of_production === $orig_date &&
        $copyright_notice === $orig_copyright &&
        $extent === $orig_extent &&
        $dimensions === $orig_dim &&
        $content_type_term === $orig_content &&
        $media_type_term === $orig_media &&
        $carrier_type_term === $orig_carrier &&
        $series_statement === $orig_series &&
        $personal_term === $orig_personal &&
        $topical_term === $orig_topical &&
        $uniform_title === $orig_uniform &&
        $status === $orig_status
    );

    if ($is_same) {
        $no_changes = true;
    }
    else {
        // Check for duplicate ISBN (exclude current book)
        $stmt = $con->prepare("SELECT book_id FROM books WHERE isbn = ? AND book_id != ?");
        $stmt->bind_param("si", $isbn, $book_id);
        $stmt->execute();
        $stmt->store_result();
        $duplicate_isbn = $stmt->num_rows > 0;
        $stmt->close();

        if ($duplicate_isbn) {
            $error_message = "A book with this ISBN already exists.";
        } else {
            // Proceed with updateF
            $sql = "UPDATE books SET
                title=?, isbn=?, issn=?, classification_number=?, item_number=?, ddc_number=?,
                relator_term=?, corporate_name=?, edition=?, place_of_production=?, name_of_producer=?,
                date_of_production=?, copyright_notice=?, extent=?, dimensions=?, content_type_term=?,
                media_type_term=?, carrier_type_term=?, series_statement=?, personal_term=?, topical_term=?,
                uniform_title=?, status=?
                WHERE book_id=?";

            $stmt = $con->prepare($sql);
            $stmt->bind_param("sssssssssssssssssssssssi",
                $title, $isbn, $issn, $classification_number, $item_number, $ddc_number,
                $relator_term, $corporate_name, $edition, $place_of_production, $name_of_producer,
                $date_of_production, $copyright_notice, $extent, $dimensions, $content_type_term,
                $media_type_term, $carrier_type_term, $series_statement, $personal_term, $topical_term,
                $uniform_title, $status, $book_id
            );
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $success = true;
            } else {
                $success = true;
                $no_changes = true;
            }

        }
    }

    $con->close();
} else {
    header("Location: ../Admin_book_preview.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Book Result</title>
    <script src="../js/sweet_alert.js"></script>
</head>
<body style="background-color: black;">
<script>
<?php if (!empty($error_message)): ?>
    Swal.fire({
        title: 'Duplicate ISBN',
        text: '<?= $error_message ?>',
        icon: 'warning',
        confirmButtonText: 'OK'
    }).then(() => {
        window.location.href = '../Admin_book_preview.php?book_id=<?= $book_id ?>';
    });
<?php elseif (isset($no_changes) && $no_changes): ?>
    Swal.fire({
        title: 'No Changes',
        text: 'No changes were made to the book information.',
        icon: 'info',
        confirmButtonText: 'OK'
    }).then(() => {
        window.location.href = '../Admin_book_preview.php?book_id=<?= $book_id ?>';
    });
<?php elseif (isset($success)): ?>
    Swal.fire({
        title: '<?= $success ? 'Success!' : 'Error!' ?>',
        text: '<?= $success ? 'Book updated successfully.' : 'Something went wrong while updating.' ?>',
        icon: '<?= $success ? 'success' : 'error' ?>',
        confirmButtonText: 'OK'
    }).then(() => { 
        window.location.href = '../Admin_book_preview.php?book_id=<?= $book_id ?>';
    });
<?php else: ?>
    Swal.fire({
        title: 'Unknown Outcome',
        text: 'Something unexpected happened.',
        icon: 'info',
        confirmButtonText: 'OK'
    }).then(() => {
        window.location.href = '../Admin_book_preview.php?book_id=<?= $book_id ?>';
    });
<?php endif; ?>
</script>


</body>
</html>
