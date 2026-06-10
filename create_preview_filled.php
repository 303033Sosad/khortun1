<?php
require_once __DIR__ . '/project/includes/functions.php';

echo "====== CREATE FILLED PREVIEW ======\n\n";

// Sample form data
$formData = [
    'academic_year' => '2567',
    'scholarship_type' => 'ทุนเรียนดี',
    'name_prefix' => 'นางสาว',
    'full_name' => 'วิชญ์ภาส อัมราใบ',
    'level' => 'ปวช.2',
    'group' => 'ก.2',
    'department' => 'ช่างไฟฟ้า',
    'birth_day' => '15',
    'birth_month' => 'มกราคม',
    'birth_year' => '2550',
    'student_age' => '17',
    'ethnicity' => 'ไทย',
    'religion' => 'พุทธศาสนา',
    'id_number' => '1234567890123',
    'house_number' => '123',
    'moo' => '4',
    'road' => 'มิตรภาพ',
    'subdistrict' => 'นครชัยสมภูมิ',
    'district' => 'บางแพ',
    'province' => 'นครปฐม',
    'postal_code' => '73160',
    'home_phone' => '033-123456',
    'mobile' => '0812345678',
    'residence_type' => 'บ้านเช่า',
    'father_name' => 'สมคิด ใจสม',
    'father_age' => '55',
    'father_ethnicity' => 'ไทย',
    'father_nationality' => 'ไทย',
    'father_religion' => 'พุทธศาสนา',
    'father_occupation' => 'ชาวไร่',
    'father_income_monthly' => '12000',
    'father_income_day' => '400',
    'father_position' => '-',
    'mother_name' => 'สมใจ ใจสม',
    'mother_age' => '52',
    'mother_ethnicity' => 'ไทย',
    'mother_nationality' => 'ไทย',
    'mother_religion' => 'พุทธศาสนา',
    'mother_occupation' => 'แม่บ้าน',
    'mother_income_monthly' => '0',
    'mother_income_day' => '0',
    'mother_position' => '-',
    'caregiver' => 'บิดา',
    'caregiver_other' => '',
    'guardian_income_monthly' => '12000',
    'family_income_day' => '400',
    'family_members' => '4',
    'siblings_working' => '1',
    'siblings_studying' => '1',
    'has_siblings' => 'มี',
];

try {
    $templateFile = get_template_file();
    if (!$templateFile) {
        echo "❌ Template file not found\n";
        exit(1);
    }
    
    ensure_output_folder();
    
    // Build context
    $context = build_document_context($formData);
    
    // Output files
    $outputDir = PROJECT_ROOT . '/output';
    $docxFile = $outputDir . '/PREVIEW_FILLED.docx';
    $pdfFile = $outputDir . '/PREVIEW_FILLED.pdf';
    
    // Generate
    echo "📄 Creating preview with sample data...\n";
    render_document($context, $docxFile, $pdfFile);
    
    echo "✅ Preview created successfully!\n\n";
    echo "📁 Output files:\n";
    echo "  • DOCX: " . basename($docxFile) . " (" . round(filesize($docxFile)/1024, 2) . " KB)\n";
    echo "  • PDF:  " . basename($pdfFile) . " (" . round(filesize($pdfFile)/1024, 2) . " KB)\n\n";
    
    // List filled values
    echo "📋 Filled data:\n";
    echo "  ✓ ชื่อ-สกุล: " . $formData['full_name'] . "\n";
    echo "  ✓ เลขประจำตัวประชาชน: " . $formData['id_number'] . "\n";
    echo "  ✓ เบอร์มือถือ: " . $formData['mobile'] . "\n";
    echo "  ✓ วันเกิด: " . $formData['birth_day'] . " " . $formData['birth_month'] . " " . $formData['birth_year'] . "\n";
    echo "  ✓ ชื่อบิดา: " . $formData['father_name'] . "\n";
    echo "  ✓ ชื่อมารดา: " . $formData['mother_name'] . "\n";
    echo "  ✓ ระดับชั้น: " . $formData['level'] . "\n";
    echo "  ✓ ประเภททุน: " . $formData['scholarship_type'] . "\n\n";
    
    echo "✅ ลองดู: project/output/PREVIEW_FILLED.pdf\n";
    
} catch (Throwable $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
