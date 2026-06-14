<?php
require 'vendor/autoload.php'; // For PDF generation via Dompdf, install it using Composer

$format = $_GET['format'] ?? '';

$con = mysqli_connect("localhost", "root", "", "Petshop_management");
if (!$con) {
    die("Could not connect" . mysqli_error($con));
}

$query = "SELECT P.pet_id, P.pet_category, A.breed, A.weight, A.height, A.age, A.fur, P.cost 
          FROM pets P, animals A 
          WHERE P.pet_id = A.pet_id";
$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) > 0) {
    $data = [];
    $header = ['Pet ID', 'Pet Category', 'Breed', 'Weight (kg)', 'Height (cm)', 'Age (m)', 'Fur', 'Cost (Rs)'];
    $data[] = $header;
    while ($row = mysqli_fetch_row($result)) {
        $data[] = $row;
    }

    if ($format === 'excel') {
        // Generate Excel file
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="animals_data.xls"');
        echo "<table border='1'>";
        foreach ($data as $line) {
            echo "<tr>";
            foreach ($line as $cell) {
                echo "<td>" . htmlspecialchars($cell) . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    } elseif ($format === 'pdf') {
        // Generate PDF file
        $html = "<h1>Animal Data</h1><table border='1' style='width: 100%; text-align: center;'>";
        foreach ($data as $index => $line) {
            $html .= "<tr>";
            foreach ($line as $cell) {
                if ($index === 0) {
                    $html .= "<th>" . htmlspecialchars($cell) . "</th>";
                } else {
                    $html .= "<td>" . htmlspecialchars($cell) . "</td>";
                }
            }
            $html .= "</tr>";
        }
        $html .= "</table>";

        // Use Dompdf to generate PDF
        $dompdf = new Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('animals_data.pdf');
    } else {
        echo "Invalid format!";
    }
} else {
    echo "No data found!";
}

mysqli_close($con);
?>
