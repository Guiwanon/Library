<?php
require_once "../database/config.php";

// Fetch borrowed books with user info where overdue_email_sent is not empty
$sql = "SELECT 
            b.title, b.isbn, b.issn, b.classification_number, b.item_number, b.ddc_number, 
            b.relator_term, b.corporate_name, b.edition, b.place_of_production, b.name_of_producer, 
            b.date_of_production, b.copyright_notice, b.extent, b.dimensions, 
            b.content_type_term, b.media_type_term, b.carrier_type_term, b.series_statement, 
            b.personal_term, b.topical_term, b.uniform_title, b.date_added,
            u.fullname, u.email, u.user_type, u.sf_id,
            br.quantity, br.borrow_date, br.returned_quantity, br.remarks, br.overdue_email_sent
        FROM books b
        INNER JOIN borrower br ON b.book_id = br.book_id
        INNER JOIN users u ON br.user_id = u.user_id
        WHERE LOWER(br.status) = 'borrowed'
          AND br.overdue_email_sent IS NOT NULL
          AND br.overdue_email_sent != ''";

$result = $con->query($sql);

if ($result->num_rows > 0) {
    // ✅ Found data → stream CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=overdue_books_' . date('Y-m-d') . '.csv');

    $output = fopen('php://output', 'w');

    // Column headers
    fputcsv($output, [
        'Title', 'ISBN', 'ISSN', 'Classification Number', 'Item Number', 'DDC Number',
        'Relator Term', 'Corporate Name', 'Edition', 'Place of Production', 'Name of Producer',
        'Date of Production', 'Copyright Notice', 'Extent', 'Dimensions',
        'Content Type Term', 'Media Type Term', 'Carrier Type Term', 'Series Statement',
        'Personal Term', 'Topical Term', 'Uniform Title', 'Date Added',
        'Full Name', 'Email', 'User Type', 'SF ID',
        'Quantity', 'Borrow Date', 'Returned Quantity', 'Remarks', 'Overdue Email Sent'
    ]);

    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }

    fclose($output);
    exit;
} else {
    // ❌ No data → return JSON so JS can catch
    header('Content-Type: application/json');
    echo json_encode(["success" => false, "message" => "No overdue borrowed books found!"]);
}
?>
