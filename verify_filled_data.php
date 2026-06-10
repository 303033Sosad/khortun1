<?php
require_once __DIR__ . '/project/includes/functions.php';

echo "====== VERIFY FILLED DATA IN PREVIEW ======\n\n";

$docxFile = PROJECT_ROOT . '/output/PREVIEW_FILLED.docx';

if (!file_exists($docxFile)) {
    echo "❌ File not found: $docxFile\n";
    exit(1);
}

$zip = new ZipArchive();
if ($zip->open($docxFile) !== true) {
    echo "❌ Cannot open DOCX file\n";
    exit(1);
}

// Read document.xml
$xmlContent = $zip->getFromName('word/document.xml');
$zip->close();

if ($xmlContent === false) {
    echo "❌ Cannot read word/document.xml\n";
    exit(1);
}

// Extract text content to verify data was inserted
$testData = [
    'วิชญ์ภาส อัมราใบ' => 'ชื่อ-นามสกุล',
    '1234567890123' => 'เลขประจำตัวประชาชน',
    '0812345678' => 'เบอร์มือถือ',
    '15' => 'วันเกิด',
    'มกราคม' => 'เดือนเกิด',
    '2550' => 'ปีเกิด',
    'สมคิด ใจสม' => 'ชื่อบิดา',
    'สมใจ ใจสม' => 'ชื่อมารดา',
    'ปวช.2' => 'ระดับชั้น',
    'ทุนเรียนดี' => 'ประเภททุน',
    'ช่างไฟฟ้า' => 'แผนกวิชา',
    'บิดา' => 'ผู้ปกครอง',
];

echo "📋 Checking filled data in PREVIEW_FILLED.docx:\n\n";
$foundCount = 0;
foreach ($testData as $value => $field) {
    if (strpos($xmlContent, $value) !== false) {
        echo "  ✅ $field: \"$value\" FOUND\n";
        $foundCount++;
    } else {
        echo "  ❌ $field: \"$value\" NOT FOUND\n";
    }
}

echo "\n📊 Summary: $foundCount / " . count($testData) . " values found\n\n";

// Show file details
if (file_exists($docxFile)) {
    $pdfFile = str_replace('.docx', '.pdf', $docxFile);
    echo "📁 Output files:\n";
    echo "  • DOCX: " . basename($docxFile) . " (" . round(filesize($docxFile)/1024, 2) . " KB)\n";
    if (file_exists($pdfFile)) {
        echo "  • PDF:  " . basename($pdfFile) . " (" . round(filesize($pdfFile)/1024, 2) . " KB)\n";
    }
}

echo "\n✅ ดูได้ที่: project/output/PREVIEW_FILLED.pdf\n";
