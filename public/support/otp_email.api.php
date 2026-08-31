<?php

require_once __DIR__ . "/../includes/config.inc.php";
require_once __DIR__ . "/../email/mailer.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

    if (!$email) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid email address.'
        ]);
        exit;
    }
    
    $_SESSION['otp']['key'] = random_int(100000, 999999);
    $_SESSION['otp']['email'] = $email;
    $_SESSION['otp']['expiry'] = time() + 900;
    
    $subject = "Your Verification Code";
    $templateFile = __DIR__ . '/../email/templates/otp.html';
    
    $recipients = [
        [
            'email' => $email,
            'placeholders' => [
                'otp' => $_SESSION['otp']['key'],
                'domain' => $_ENV['domain']
            ],
        ]
    ];
    
    $sent = sendEmail($recipients, $subject, $templateFile);
    
    echo json_encode([
        'success' => true
    ]);
    
    exit;
}

