<?php
require_once "../database/config.php";

// Set timezone to Philippine time
date_default_timezone_set('Asia/Manila');

// Fetch borrowed books with user info
$sql = "SELECT 
            b.title, b.isbn, b.issn, b.classification_number, b.item_number, b.ddc_number, 
            b.relator_term, b.corporate_name, b.edition, b.place_of_production, b.name_of_producer, 
            b.date_of_production, b.copyright_notice,
            b.extent, b.dimensions, 
            b.content_type_term, b.media_type_term, b.carrier_type_term, b.series_statement,
            b.personal_term, b.topical_term, b.uniform_title, b.date_added,

            u.fullname, u.email, u.user_type, u.sf_id,

            br.quantity, br.borrow_date, br.return_date, 
            br.returned_quantity, br.remarks
        FROM books b
        INNER JOIN borrower br ON b.book_id = br.book_id
        INNER JOIN users u ON br.user_id = u.user_id
        WHERE LOWER(br.status) = 'pending'
          AND (br.overdue_email_sent IS NULL OR br.overdue_email_sent = 0)";

$result = $con->query($sql);

if ($result->num_rows > 0) {

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=pending_borrowed_books_' . date('Y-m-d') . '.csv');

    $output = fopen('php://output', 'w');

    // CSV Headers
    $headers = [
        'Title', 'ISBN', 'ISSN', 'Classification Number', 'Item Number', 'DDC Number',
        'Relator Term', 'Corporate Name', 'Edition', 'Place of Production', 'Name of Producer',
        'Date of Production', 'Copyright Notice', 'Extent', 'Dimensions',
        'Content Type Term', 'Media Type Term', 'Carrier Type Term', 'Series Statement',
        'Personal Term', 'Topical Term', 'Uniform Title', 'Date Added',
        'Full Name', 'Email', 'User Type', 'SF ID',
        'Quantity', 'Borrow Date', 'Return Date', 'Returned Quantity', 'Remarks'
    ];

    fputcsv($output, $headers);

    // Output rows in correct order
    while ($row = $result->fetch_assoc()) {

        $line = [
            $row['title'], $row['isbn'], $row['issn'], $row['classification_number'], $row['item_number'], $row['ddc_number'],
            $row['relator_term'], $row['corporate_name'], $row['edition'], $row['place_of_production'], $row['name_of_producer'],
            $row['date_of_production'], $row['copyright_notice'], $row['extent'], $row['dimensions'],
            $row['content_type_term'], $row['media_type_term'], $row['carrier_type_term'], $row['series_statement'],
            $row['personal_term'], $row['topical_term'], $row['uniform_title'], $row['date_added'],
            $row['fullname'], $row['email'], $row['user_type'], $row['sf_id'],
            $row['quantity'], $row['borrow_date'], $row['return_date'], $row['returned_quantity'], $row['remarks']
        ];

        fputcsv($output, $line);
    }

    fclose($output);
    exit;

} else {
    header('Content-Type: application/json');
    echo json_encode(["success" => false, "message" => "No pending borrowed books found!"]);
}
?>
