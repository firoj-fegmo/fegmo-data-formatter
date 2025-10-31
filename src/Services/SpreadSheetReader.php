<?php
namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class SpreadSheetReader
{
    public function loadNormalData(string $filePath): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $headers = [];
        foreach ($worksheet->getRowIterator(1, 1) as $headerRow) {
            foreach ($headerRow->getCellIterator() as $cell) {
                $headers[$cell->getColumn()] = $cell->getValue();
            }
        }

        $data = [];
        foreach ($worksheet->getRowIterator(2) as $row) {
            $rowData = [];
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(true);

            foreach ($cellIterator as $cell) {
                $columnLetter = $cell->getColumn();
                if (isset($headers[$columnLetter])) {
                    $rowData[$headers[$columnLetter]] = $cell->getValue();
                }
            }
            $data[] = $rowData;
        }
        
        return $data;
    }

    public function loadProductData($filePath): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $headers = [];
        $firstHeader = [];
        foreach ($worksheet->getRowIterator(1, 1) as $headerRow) {
            foreach ($headerRow->getCellIterator() as $cell) {
                $firstHeader[$cell->getColumn()] = $cell->getValue();
            }
        }

        // Detect two-row header by checking for duplicate labels in row 1 (grouped headers)
        $firstHeaderValues = array_values(array_filter($firstHeader, fn($v) => $v !== null && $v !== ''));
        $hasDuplicateGroupHeaders = count($firstHeaderValues) !== count(array_unique($firstHeaderValues));

        $startDataRow = 2;

        if ($hasDuplicateGroupHeaders) {
            // Build headers using row 1 groups + row 2 labels
            foreach ($worksheet->getRowIterator(2, 2) as $headerRow) {
                $currentGroup = "";
                foreach ($headerRow->getCellIterator() as $cell) {
                    $currentGroup = !empty($firstHeader[$cell->getColumn()]) ? $firstHeader[$cell->getColumn()] : $currentGroup;
                    $secondLabel = $cell->getValue();
                    $headers[$cell->getColumn()] = $secondLabel !== null && $secondLabel !== '' ? $secondLabel : $currentGroup;
                }
            }
            $startDataRow = 3;
        } else {
            // Single header row
            $headers = $firstHeader;
            $startDataRow = 2;
        }

        $data = [];
        foreach ($worksheet->getRowIterator($startDataRow) as $row) {
            $rowData = [];
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(true);

            foreach ($cellIterator as $cell) {
                $columnLetter = $cell->getColumn();
                if (isset($headers[$columnLetter])) {
                    $rowData[$headers[$columnLetter]] = $cell->getValue();
                }
            }

            // Skip fully empty rows
            $nonEmptyValues = array_filter($rowData, function ($v) {
                return !($v === null || $v === '');
            });
            if (!empty($nonEmptyValues)) {
                $data[] = $rowData;
            }
        }

        return $data;
    }

    public function saveData(array $data, string $fileName)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
  
        foreach ($data as $rowIndex => $row) {
            foreach ($row as $colIndex => $value) {
                // Calculate the cell address
                $cell = Coordinate::stringFromColumnIndex($colIndex + 1) . ($rowIndex + 1);
                $sheet->setCellValue($cell, $value);
            }
        }
  
          // Write the spreadsheet to a file
          $writer = new Xlsx($spreadsheet);
          $fileName = './public/export_'.$fileName.'.xlsx';
  
          // Create a temporary file in memory
        //   $tempFile = tempnam(sys_get_temp_dir(), $fileName);
        //   dump($tempFile);die;
          $writer->save($fileName);
    }
}