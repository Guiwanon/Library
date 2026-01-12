<?php
require_once "../database/config.php";

if(isset($_FILES['book_file']) && $_FILES['book_file']['error'] === 0){
    $fileTmp = $_FILES['book_file']['tmp_name'];
    $inserted = 0;
    $rowNum = 0;
    $errors = [];
    $currentYear = date('Y');

    // Track ISBNs to prevent duplicates in the same file
    $fileISBNs = [];

    if (($handle = fopen($fileTmp, "r")) !== FALSE) {
        while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $rowNum++;
            if($rowNum == 1) continue; // skip header row

            // Map CSV columns to DB fields
            $title = $row[0] ?? '';
            $isbn = trim($row[1] ?? '');
            $issn = $row[2] ?? '';
            $classification_number = $row[3] ?? '';
            $item_number = $row[4] ?? '';
            $ddc_number = $row[5] ?? '';
            $relator_term = $row[6] ?? '';
            $corporate_name = $row[7] ?? '';
            $edition = $row[8] ?? '';
            $place_of_production = $row[9] ?? '';
            $name_of_producer = $row[10] ?? '';
            $date_of_production = $row[11] ?? '';
            $copyright_notice = $row[12] ?? '';
            $extent = $row[13] ?? '';
            $dimensions = $row[14] ?? '';
            $content_type_term = $row[15] ?? '';
            $media_type_term = $row[16] ?? '';
            $carrier_type_term = $row[17] ?? '';
            $series_statement = $row[18] ?? '';
            $personal_term = $row[19] ?? '';
            $topical_term = $row[20] ?? '';
            $uniform_title = $row[21] ?? '';
            $status = 'available';
            $date_added = date('Y-m-d');

            // --- VALIDATION ---

            // 1. Check duplicate ISBN inside same file
            if(in_array($isbn, $fileISBNs)){
                $errors[] = "Duplicate ISBN '$isbn' found in the CSV (Row $rowNum).";
                continue;
            }
            $fileISBNs[] = $isbn;

            // 2. Check duplicate ISBN in database
            $check = $con->prepare("SELECT COUNT(*) FROM books WHERE isbn = ?");
            $check->bind_param("s", $isbn);
            $check->execute();
            $check->bind_result($count);
            $check->fetch();
            $check->close();
            if($count > 0){
                $errors[] = "ISBN '$isbn' already exists in database (Row $rowNum).";
                continue;
            }

            // 3. Check future year in date_of_production
            if(!empty($date_of_production) && is_numeric($date_of_production)){
                if((int)$date_of_production > (int)$currentYear){
                    $errors[] = "Date of production '$date_of_production' is invalid (future year) in Row $rowNum.";
                    continue;
                }
            }

            // Insert valid row
            $stmt = $con->prepare("INSERT INTO books (title, isbn, issn, classification_number, item_number, ddc_number, relator_term, corporate_name, edition, place_of_production, name_of_producer, date_of_production, copyright_notice, extent, dimensions, content_type_term, media_type_term, carrier_type_term, series_statement, personal_term, topical_term, uniform_title, status, date_added) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param(
                "ssssssssssssssssssssssss",
                $title, $isbn, $issn, $classification_number, $item_number, $ddc_number, $relator_term, $corporate_name, $edition, $place_of_production, $name_of_producer, $date_of_production, $copyright_notice, $extent, $dimensions, $content_type_term, $media_type_term, $carrier_type_term, $series_statement, $personal_term, $topical_term, $uniform_title, $status, $date_added
            );

            if($stmt->execute()){
                $inserted++;
            }
            $stmt->close();
        }
        fclose($handle);

        if(!empty($errors)){
            echo json_encode(['success'=>false, 'message'=> implode("<br>", $errors)]);
        } else {
            echo json_encode(['success'=>true, 'message'=> "$inserted books uploaded successfully!"]);
        }
    } else {
        echo json_encode(['success'=>false, 'message'=> 'Failed to open CSV file.']);
    }

} else {
    echo json_encode(['success'=>false, 'message'=> 'No file uploaded or file upload error.']);
}
?>
