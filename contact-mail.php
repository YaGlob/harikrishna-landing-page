<?php
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

$landingPage = 'cardiologist-in-chennai';
$autoloadPath = __DIR__ . '/vendor/autoload.php';
$smtpLogFile = __DIR__ . '/smtp-error.log';

/*
 * SMTP config section.
 * For production, set these environment variables instead of hard-coding secrets:
 * GMAIL_SMTP_USERNAME=digitalmarketing@yaglob.com
 * GMAIL_SMTP_APP_PASSWORD=your-mail-app-password
 */
$smtpConfig = [
    'host' => 'smtp.gmail.com',
    'port' => 587,
    'encryption' => 'tls',
    'auth' => true,
    'username' => getenv('GMAIL_SMTP_USERNAME') ?: 'digitalmarketing@yaglob.com',
    'password' => getenv('GMAIL_SMTP_APP_PASSWORD') ?: 'Welcome@321',
    'from_email' => getenv('GMAIL_SMTP_USERNAME') ?: 'digitalmarketing@yaglob.com',
    'from_name' => 'Dr. Harikrishnan Cardiology',
    'to_email' => 'digitalmarketing@yaglob.com',
    'to_name' => 'Appointment Desk',
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $landingPage . '#appointment');
    exit;
}

function clean_input(string $value): string
{
    return trim(filter_var($value, FILTER_SANITIZE_SPECIAL_CHARS));
}

function is_valid_phone(string $value): bool
{
    $digits = preg_replace('/\D+/', '', $value);

    return (bool) preg_match('/^[6-9][0-9]{9}$/', $digits);
}

function has_header_injection(string $value): bool
{
    return preg_match('/[\r\n]/', $value) === 1;
}

function render_response(string $title, string $message, string $landingPage, bool $isError = false): void
{
    if ($isError) {
        http_response_code(500);
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body class="response-page">
        <div class="response-card">
            <h1><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h1>
            <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
            <a class="btn btn-primary" href="<?php echo htmlspecialchars($landingPage, ENT_QUOTES, 'UTF-8'); ?>#home">Back to home</a>
        </div>
    </body>
    </html>
    <?php
}

$name = clean_input($_POST['name'] ?? '');
$mobile = preg_replace('/\D+/', '', clean_input($_POST['mobile'] ?? ''));
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$specialty = clean_input($_POST['specialty'] ?? '');
$appointmentTime = clean_input($_POST['appointment_time'] ?? '');
$errors = [];

if ($name === '') {
    $errors[] = 'Please enter your name.';
} elseif (!preg_match('/^[A-Za-z .]{2,60}$/', $name)) {
    $errors[] = 'Please use letters and spaces only for your name.';
}

if ($mobile === '') {
    $errors[] = 'Please enter your phone number.';
} elseif (!is_valid_phone($mobile)) {
    $errors[] = 'Please enter a valid 10-digit phone number.';
}

if ($email === '') {
    $errors[] = 'Please enter your email address.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
} elseif (has_header_injection($email)) {
    $errors[] = 'Please enter a valid email address.';
}

if ($specialty === '') {
    $errors[] = 'Please choose a specialty.';
} elseif (has_header_injection($specialty)) {
    $errors[] = 'Please choose a valid specialty.';
}

$appointmentTimestamp = strtotime($appointmentTime);

if ($appointmentTime === '' || $appointmentTimestamp === false) {
    $errors[] = 'Please select a date and time.';
} elseif ($appointmentTimestamp < time() - 60) {
    $errors[] = 'Please select a future date and time.';
}

if (!empty($errors)) {
    http_response_code(422);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Appointment Form Error</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body class="response-page">
        <div class="response-card">
            <h1>Please check your details</h1>
            <ul>
                <?php foreach ($errors as $error) : ?>
                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
            <a class="btn btn-primary" href="<?php echo htmlspecialchars($landingPage, ENT_QUOTES, 'UTF-8'); ?>#appointment">Back to form</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

if (!file_exists($autoloadPath)) {
    error_log('PHPMailer autoload file missing. Run: composer require phpmailer/phpmailer' . PHP_EOL, 3, $smtpLogFile);
    render_response(
        'Unable to send enquiry',
        'The email service is not configured yet. Please call the clinic to book your appointment.',
        $landingPage,
        true
    );
    exit;
}

require $autoloadPath;

if (
    $smtpConfig['username'] === 'your-gmail-address@gmail.com' ||
    $smtpConfig['password'] === 'your-gmail-app-password' ||
    has_header_injection($smtpConfig['from_email']) ||
    has_header_injection($smtpConfig['to_email'])
) {
    error_log('SMTP credentials are missing or invalid in contact-mail.php.' . PHP_EOL, 3, $smtpLogFile);
    render_response(
        'Unable to send enquiry',
        'The email service is not configured yet. Please call the clinic to book your appointment.',
        $landingPage,
        true
    );
    exit;
}

$subject = 'New Appointment Enquiry - Dr. Harikrishnan Cardiology';
$body = "New appointment enquiry\n\n";
$body .= "Name: {$name}\n";
$body .= "Mobile: {$mobile}\n";
$body .= "Email: {$email}\n";
$body .= "Specialty: {$specialty}\n";
$body .= "Date & Time: {$appointmentTime}\n";

try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = $smtpConfig['host'];
    $mail->SMTPAuth = $smtpConfig['auth'];
    $mail->Username = $smtpConfig['username'];
    $mail->Password = $smtpConfig['password'];
    $mail->SMTPSecure = $smtpConfig['encryption'];
    $mail->Port = $smtpConfig['port'];
    $mail->CharSet = 'UTF-8';

    $mail->setFrom($smtpConfig['from_email'], $smtpConfig['from_name']);
    $mail->addAddress($smtpConfig['to_email'], $smtpConfig['to_name']);
    $mail->addReplyTo($email, $name);
    $mail->Subject = $subject;
    $mail->Body = $body;
    $mail->AltBody = $body;

    $mail->send();

    render_response(
        'Thank you',
        'Your appointment enquiry has been sent. Our clinic team will contact you shortly.',
        $landingPage
    );
} catch (Exception $exception) {
    error_log(
        '[' . date('Y-m-d H:i:s') . '] SMTP error: ' . $exception->getMessage() . ' | PHPMailer: ' . ($mail->ErrorInfo ?? '') . PHP_EOL,
        3,
        $smtpLogFile
    );

    render_response(
        'Unable to send enquiry',
        'Sorry, we could not send your enquiry right now. Please call the clinic to book your appointment.',
        $landingPage,
        true
    );
}
