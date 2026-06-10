<?php
require_once 'project/includes/functions.php';

$templatePath = 'docx/แบบใบสมัครขอรับทุนการศึกษาวิทยาลัยเทคนิคสระบุรีFN - Copy.docx';
$outputPath = 'project/docx/template.docx'; // Standard template name

// Copy the original
if (!copy($templatePath, $outputPath)) {
    die("Error copying template\n");
}

// Open as ZIP
$zip = new ZipArchive();
if ($zip->open($outputPath) !== true) {
    die("Error opening DOCX\n");
}

$docXml = $zip->getFromName('word/document.xml');

// Create placeholder section for all form fields
$fields = [
    'academic_year', 'scholarship_type', 'name_prefix', 'full_name', 'level', 'group', 'department',
    'birth_day', 'birth_month', 'birth_year', 'student_age', 'ethnicity', 'religion', 'id_number',
    'house_number', 'moo', 'road', 'subdistrict', 'district', 'province', 'postal_code',
    'home_phone', 'mobile', 'residence_type',
    'father_name', 'father_age', 'father_ethnicity', 'father_nationality', 'father_religion',
    'father_occupation', 'father_income_monthly', 'father_income_day', 'father_position',
    'mother_name', 'mother_age', 'mother_ethnicity', 'mother_nationality', 'mother_religion',
    'mother_occupation', 'mother_income_monthly', 'mother_income_day', 'mother_position',
    'caregiver', 'caregiver_other', 'guardian_income_monthly', 'family_income_day', 'family_members',
    'siblings_working', 'siblings_studying', 'has_siblings',
    'sibling1_name', 'sibling1_age', 'sibling1_class', 'sibling1_school',
    'sibling2_name', 'sibling2_age', 'sibling2_class', 'sibling2_school',
    'sibling3_name', 'sibling3_age', 'sibling3_class', 'sibling3_school',
    'grade_m3', 'grade_m6', 'grade_voc1', 'grade_voc2', 'grade_voc3', 'grade_vocs1',
    'study_cost_per_day', 'work_exp1', 'work_exp2', 'work_exp3', 'volunteer_activity',
];

// Build a data section with all placeholders at the end of the document
$placeholderPara = '<w:p><w:r><w:t>';
$closeParag = '</w:t></w:r></w:p>';

$placeholderSection = '';
$placeholderSection .= '<w:p><w:r><w:t>' . str_repeat('=', 50) . '</w:t></w:r></w:p>';
$placeholderSection .= '<w:p><w:r><w:t>Data Fields (for merging):</w:t></w:r></w:p>';

// Add placeholders in a structured way - one per paragraph
foreach ($fields as $field) {
    $placeholderSection .= $placeholderPara . '{{' . $field . '}}' . $closeParag;
}

// Insert before </w:body> or </w:document>
if (strpos($docXml, '</w:body>') !== false) {
    $newDocXml = str_replace('</w:body>', $placeholderSection . '</w:body>', $docXml);
} else {
    $newDocXml = str_replace('</w:document>', $placeholderSection . '</w:document>', $docXml);
}

$zip->addFromString('word/document.xml', $newDocXml);
$zip->close();

echo "✓ Created working template: $outputPath\n";
echo "✓ Added " . count($fields) . " placeholder fields\n";

// Verify
$zip2 = new ZipArchive();
$zip2->open($outputPath);
$verified = $zip2->getFromName('word/document.xml');
$placeholderCount = substr_count($verified, '{{');
echo "✓ Verification: $placeholderCount placeholders found\n";
$zip2->close();
?>
