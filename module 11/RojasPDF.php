<?php
// Dan Rojas
// mod 11
// 11-Oct-2026

// A program which connects to a database, collects table data, creates and populates a PDF with an informative pragraph 
// and table containing the collected data.

$paragraph = 'The Scoville scale is a measurement used to determine how spicy a pepper or hot sauce is.'
    . 'It measures the amount of capsaicin, the chemical that creates the burning sensation when eating spicy foods.'
    . 'The scale is measured in Scoville Heat Units (SHU), with higher numbers indicating greater spiciness.'
    . 'For example, a bell pepper has 0 SHU, a jalapeno has around 2,500-8,000 SHU, and a Carolina Reaper can exceed 1.5 million SHU.'
    . 'The scale helps people compare the heat levels of different peppers and decide how spicy they want their food to be.';

// Connect to the database
$conn = new mysqli("localhost", "student1", "pass", "baseball_01");

if ($conn->connect_error) {
    die("ERROR: Unable to connect: " . $conn->connect_error);
}

$sql = "SELECT * FROM chili_peppers";
$rs = mysqli_query($conn, $sql);

if (!$rs) {
    exit("Error in SQL");
}

require("./fpdf/fpdf.php");

$pdf = new FPDF();
$pdf->AddPage();

// General information about chili peppers
$pdf->SetFont('Arial', '', 10);
$pdf->MultiCell(180, 10, $paragraph, 0, 'c');

$pdf->Ln(20);

// Table header set up
$width_cell = array(20, 40, 40, 40, 40);
$pdf->setFont('Arial', 'B', 12);
$pdf->setFillColor(150, 150, 150);
$pdf->Cell($width_cell[0], 10, 'ID', 1, 0, 'c', true);
$pdf->Cell($width_cell[1], 10, 'NAME', 1, 0, 'c', true);
$pdf->Cell($width_cell[2], 10, 'ORIGIN', 1, 0, 'c', true);
$pdf->Cell($width_cell[3], 10, 'SCOVILLE', 1, 0, 'c', true);
$pdf->Cell($width_cell[4], 10, 'COLOR', 1, 1, 'c', true);

// Table data row setup
$pdf->setFont('Arial', '', 10);
$pdf->setFillColor(100, 100, 100);
$fill = false;
if (mysqli_num_rows($rs) > 0) {
    while ($row = mysqli_fetch_assoc($rs)) {
        $pdf->Cell($width_cell[0], 10, $row['id'], 1, 0, 'c', $fill);
        $pdf->Cell($width_cell[1], 10, $row['name'], 1, 0, 'c', $fill);
        $pdf->Cell($width_cell[2], 10, $row['origin'], 1, 0, 'c', $fill);
        $pdf->Cell($width_cell[3], 10, $row['scoville'], 1, 0, 'c', $fill);
        $pdf->Cell($width_cell[4], 10, $row['color'], 1, 1, 'c', $fill);
    }

    // Table footer set up
    $pdf->setFont('Arial', 'B', 12);
    $pdf->setFillColor(150, 150, 150);
    $pdf->Cell(180, 10, 'Total number of records: ' . mysqli_num_rows($rs), 1, 1, 'R', true);
}
$conn->close();

// Output immediately to the browser
$pdf->Output('I', 'chili_peppers.pdf');
