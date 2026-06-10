<?php
$templateFile = 'd:/Fill in capital/project/docx/แบบใบสมัครขอรับทุนการศึกษาวิทยาลัยเทคนิคสระบุรีFN.docx';

$zip = new ZipArchive();
if ($zip->open($templateFile) !== true) {
    echo "❌ Cannot open template\n";
    exit(1);
}

$xml = $zip->getFromName('word/document.xml');
$zip->close();

echo "====== CHECKING PLACEHOLDER FORMAT ======\n\n";

// Check for different placeholder formats
$patterns = [
    '{{' => 'Double brace format: {{field}}',
    'MERGEFIELD' => 'Mail merge format: MERGEFIELD',
    'w:bookmarkStart' => 'Bookmark format',
    'w:instrText' => 'Instruction text (contains MERGEFIELD)',
];

foreach ($patterns as $pattern => $desc) {
    if (strpos($xml, $pattern) !== false) {
        echo "✅ Found: $desc\n";
    }
}

echo "\n--- Sample of XML (first 2000 chars) ---\n";
echo substr($xml, 0, 2000) . "\n";

echo "\n--- Search for any 'field' patterns ---\n";
if (preg_match_all('/{{([^}]+)}}/', $xml, $m)) {
    echo "Found {{}} placeholders:\n";
    print_r(array_unique($m[1]));
} else {
    echo "No {{}} placeholders found\n";
}

// Look for MERGEFIELD
if (preg_match_all('/MERGEFIELD\s+([^\s\\\\]+)/', $xml, $m)) {
    echo "\nFound MERGEFIELD placeholders:\n";
    print_r(array_unique($m[1]));
} else {
    echo "\nNo MERGEFIELD placeholders found\n";
}
