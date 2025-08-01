 
<?php
header('Content-Type: application/json');

// Sanitize input data
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Get form data
$name = sanitizeInput($_POST['name']);
$email = sanitizeInput($_POST['email']);
$phone = sanitizeInput($_POST['phone']);
$position = sanitizeInput($_POST['position']);
$coverLetter = sanitizeInput($_POST['cover_letter']);

// Validate required fields
if (empty($name) || empty($email) || empty($position)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

// Handle file upload
$uploadDir = '../uploads/';
$fileName = basename($_FILES['resume']['name']);
$filePath = $uploadDir . $fileName;
$fileType = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

// Check if file is a PDF or DOC/DOCX
$allowedTypes = ['pdf', 'doc', 'docx'];
if (!in_array($fileType, $allowedTypes)) {
    echo json_encode(['success' => false, 'message' => 'Only PDF, DOC, and DOCX files are allowed.']);
    exit;
}

// Check file size (5MB max)
if ($_FILES['resume']['size'] > 5000000) {
    echo json_encode(['success' => false, 'message' => 'File size must be less than 5MB.']);
    exit;
}

// Create uploads directory if it doesn't exist
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Move uploaded file
if (!move_uploaded_file($_FILES['resume']['tmp_name'], $filePath)) {
    echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
    exit;
}

// Email configuration
$to = 'careers@baashi-interpretation.com';
$emailSubject = "Job Application for $position";
$emailBody = "
    <h2>New Job Application</h2>
    <p><strong>Name:</strong> $name</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Phone:</strong> $phone</p>
    <p><strong>Position:</strong> $position</p>
    <p><strong>Cover Letter:</strong><br> $coverLetter</p>
    <p><strong>Resume:</strong> $fileName</p>
";

$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: $name <$email>\r\n";
$headers .= "Reply-To: $email\r\n";

// Send email with attachment
$fileContent = file_get_contents($filePath);
$fileContent = chunk_split(base64_encode($fileContent));
$boundary = md5(time());

$headers .= "\r\n";
$headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";
$headers .= "This is a multi-part message in MIME format.\r\n";

$emailBody = "--$boundary\r\n";
$emailBody .= "Content-Type: text/html; charset=\"UTF-8\"\r\n";
$emailBody .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
$emailBody .= $emailBody . "\r\n\r\n";
$emailBody .= "--$boundary\r\n";
$emailBody .= "Content-Type: application/octet-stream; name=\"$fileName\"\r\n";
$emailBody .= "Content-Transfer-Encoding: base64\r\n";
$emailBody .= "Content-Disposition: attachment\r\n\r\n";
$emailBody .= $fileContent . "\r\n\r\n";
$emailBody .= "--$boundary--";

if (mail($to, $emailSubject, $emailBody, $headers)) {
    echo json_encode(['success' => true, 'message' => 'Thank you for your application! We will review your information and get back to you soon.']);
} else {
    echo json_encode(['success' => false, 'message' => 'There was a problem submitting your application. Please try again later.']);
}
?>