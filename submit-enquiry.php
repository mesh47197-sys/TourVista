<?php
// TOURVISTA enquiry receiver for local XAMPP use. No database is required.
declare(strict_types=1);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}
function clean(string $value): string {
    $value = trim($value);
    $value = str_replace(["\\r", "\\n"], ' ', $value);
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$name = clean((string)($_POST['name'] ?? ''));
$emailRaw = trim((string)($_POST['email'] ?? ''));
$email = filter_var($emailRaw, FILTER_VALIDATE_EMAIL);
$phone = clean((string)($_POST['phone'] ?? ''));
$message = clean((string)($_POST['message'] ?? ''));
$consent = (string)($_POST['consent'] ?? '') === 'yes';
if ($name === '' || !$email || !$consent) {
    http_response_code(400);
    exit('Please go back and provide a valid name, email, message and consent.');
}
$record = [
    date('Y-m-d H:i:s'), clean((string)($_POST['form_type'] ?? 'Booking enquiry')),
    $name, $email, $phone, clean((string)($_POST['destination'] ?? '')),
    clean((string)($_POST['package'] ?? '')), clean((string)($_POST['travel_date'] ?? '')),
    clean((string)($_POST['travellers'] ?? '')), $message
];
$dataDir = __DIR__ . DIRECTORY_SEPARATOR . 'data';
if (!is_dir($dataDir) && !mkdir($dataDir, 0755, true)) {
    http_response_code(500);
    exit('The data folder could not be created. Check folder permissions.');
}
$file = $dataDir . DIRECTORY_SEPARATOR . 'enquiries.csv';
$isNew = !file_exists($file);
$handle = fopen($file, 'ab');
if (!$handle) {
    http_response_code(500);
    exit('Could not save your enquiry. Check that the data folder is writable.');
}
if (flock($handle, LOCK_EX)) {
    if ($isNew) fputcsv($handle, ['Submitted at','Type','Name','Email','Phone','Destination','Package','Travel date','Travellers','Message']);
    fputcsv($handle, $record);
    flock($handle, LOCK_UN);
}
fclose($handle);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Enquiry received | TOURVISTA</title><link rel="stylesheet" href="css/style.css"></head>
<body><main class="section container" style="max-width:700px;text-align:center"><p class="eyebrow dark">TOURVISTA</p><h1 style="color:#071b35;margin:15px 0">Thank you, <?php echo $name; ?>!</h1><p>Your enquiry has been saved on this website. This is not a confirmed booking; the TOURVISTA team should contact you to discuss availability and final prices.</p><p style="margin:25px"><a class="btn btn-primary" href="index.html">Return to homepage</a></p></main></body></html>
