<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "covid";


require 'vendor/autoload.php'; // Adjust the path to autoload.php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;



$connection = new mysqli($servername, $username, $password, $dbname);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$sql = "SELECT name,gender,hospital,test,result,date FROM test";
$result = $connection->query($sql);

if ($result->num_rows > 0) {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set title
    $sheet->setCellValue('A1', 'Vaccination Report');
    $sheet->mergeCells('A1:F1');
    $sheet->getStyle('A1:F1')->getFont()->setBold(true)->setSize(16);
    $sheet->getStyle('A1:F1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheet->getRowDimension(1)->setRowHeight(30);

    // Set column headers
    $sheet->setCellValue('A2', 'Name');
    $sheet->setCellValue('B2', 'Gender');
    $sheet->setCellValue('C2', 'Hospital');
    $sheet->setCellValue('D2', 'Test');
    $sheet->setCellValue('E2', 'Result');
    $sheet->setCellValue('F2', 'Date');

    // Style headers
    $headerStyle = [
        'font' => ['bold' => true],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'CCCCCC']],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    ];
    $sheet->getStyle('A2:F2')->applyFromArray($headerStyle);

    // Set data starting row
    $row = 3;
    while ($row_data = $result->fetch_assoc()) {
        $sheet->setCellValue('A' . $row, $row_data['name']);
        $sheet->setCellValue('B' . $row, $row_data['gender']);
        $sheet->setCellValue('C' . $row, $row_data['hospital']);
        $sheet->setCellValue('D' . $row, $row_data['test']);
        $sheet->setCellValue('E' . $row, $row_data['result']);
        $sheet->setCellValue('F' . $row, $row_data['date']);
        $row++;
    }

    // Auto-size columns
    foreach(range('A', 'F') as $columnID) {
        $sheet->getColumnDimension($columnID)->setAutoSize(true);
    }

    $writer = new Xlsx($spreadsheet);
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="vaccination_report.xlsx"');
    header('Cache-Control: max-age=0');
    $writer->save('php://output');
} else {
    echo "0 results";
}

$connection->close();
?>
