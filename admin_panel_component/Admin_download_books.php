<?php
require_once "../database/config.php";

// Fetch only available books where carrier_type_term is not empty or zero
$sql = "SELECT title, isbn, issn, classification_number, item_number, ddc_number, 
               relator_term, corporate_name, edition, place_of_production, name_of_producer, 
               date_of_production, copyright_notice, extent, dimensions, 
               content_type_term, media_type_term, carrier_type_term, series_statement, 
               personal_term, topical_term, uniform_title, date_added 
        FROM books
        WHERE LOWER(status) = 'available'
          AND carrier_type_term IS NOT NULL
          AND carrier_type_term != ''
          AND carrier_type_term != '0'";

$result = $con->query($sql);

if($result && $result->num_rows > 0){
    // Set headers to download CSV  
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=available_books_' . date('Y-m-d') . '.csv');

    $output = fopen('php://output', 'w');

    // Column headers
    fputcsv($output, [
        'Title', 'ISBN', 'ISSN', 'Classification Number', 'Item Number', 'DDC Number', 
        'Relator Term', 'Corporate Name', 'Edition', 'Place of Production', 'Name of Producer', 
        'Date of Production', 'Copyright Notice', 'Extent', 'Dimensions', 
        'Content Type Term', 'Media Type Term', 'Carrier Type Term', 'Series Statement', 
        'Personal Term', 'Topical Term', 'Uniform Title', 'Date Added'
    ]);

    while($row = $result->fetch_assoc()){
        fputcsv($output, $row);
    }

    fclose($output);
    exit;
} 

// ❌ No valid books → just exit so JS can handle SweetAlert
exit;
?>
