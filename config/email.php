<?php
/**
 * Email Configuration
 * Settings for PHPMailer email functionality
 *
 * SMTP credentials are read from environment variables. Never commit them.
 * - Production (Railway): set SMTP_USERNAME and SMTP_PASSWORD in the service's variables.
 * - Local development: copy .env.example to .env and fill it in (.env is git-ignored).
 */

// Load a local .env file for development. Variables already set in the
// environment take precedence. Wrapped in a closure so no variables leak into
// the scope of the code that requires this file.
(function () {
    $envFile = __DIR__ . '/../.env';
    if (!is_readable($envFile)) {
        return;
    }
    foreach (file($envFile, FILE_IGNORE_NEW_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        if ($key !== '' && getenv($key) === false) {
            putenv($key . '=' . trim($value, "\"'"));
        }
    }
})();

return [
    'smtp' => [
        'host' => getenv('SMTP_HOST') ?: 'smtp.gmail.com',
        'port' => (int) (getenv('SMTP_PORT') ?: 587),
        'encryption' => 'tls',
        'username' => getenv('SMTP_USERNAME') ?: '',
        'password' => getenv('SMTP_PASSWORD') ?: '',
        'from_email' => getenv('SMTP_FROM_EMAIL') ?: (getenv('SMTP_USERNAME') ?: ''),
        'from_name' => 'NELVINTO Liquors store'
    ],
    
    'verification' => [
        'email_subject' => 'Email Verification - NELVINTO Liquors store',
        'phone_subject' => 'Phone Verification - NELVINTO Liquors store',
        'code_expiry_minutes' => 15
    ],
    
    'templates' => [
        'email_verification' => '
            <h2>Email Verification</h2>
            <p>Thank you for registering with Wines & Liquors!</p>
            <p>Your verification code is: <strong>{code}</strong></p>
            <p>This code will expire in {expiry_minutes} minutes.</p>
            <p>If you didn\'t request this verification, please ignore this email.</p>
            <br>
            <p>Best regards,<br>Wines & Liquors Team</p>
        ',
        
        'phone_verification' => '
            <h2>Phone Verification</h2>
            <p>Thank you for registering with Wines & Liquors!</p>
            <p>Your verification code is: <strong>{code}</strong></p>
            <p>This code will expire in {expiry_minutes} minutes.</p>
            <p>If you didn\'t request this verification, please ignore this message.</p>
            <br>
            <p>Best regards,<br>Wines & Liquors Team</p>
        '
    ]
];
?>
