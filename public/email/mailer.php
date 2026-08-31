<?php
/**
 * mailer.php — LOCAL DEVELOPMENT STUB
 * =====================================
 * The real email/mailer.php was NOT included in the files provided.
 * otp_email.api.php calls:
 *     sendEmail($recipients, $subject, $templateFile)
 *
 * The production version presumably sends via SMTP or an email API
 * (e.g. PHPMailer, SendGrid, etc.) using credentials that must NOT be
 * hardcoded here. Since no email credentials are available locally, this
 * stub writes the "sent" email to a local log file instead, so the OTP
 * flow can still be tested end-to-end (you'll read the code from the log
 * rather than an inbox).
 *
 * ACTION NEEDED: get the real mailer.php (and whatever credentials/service
 * it needs) from the client when ready to test actual email delivery.
 */

function sendEmail(array $recipients, string $subject, string $templateFile): bool
{
    if (!file_exists($templateFile)) {
        error_log("[mailer stub] Template not found: {$templateFile}");
        return false;
    }

    $template = file_get_contents($templateFile);
    $logPath  = __DIR__ . '/local_mail_log.txt';

    foreach ($recipients as $recipient) {
        $body = $template;
        foreach ($recipient['placeholders'] as $key => $value) {
            $body = str_replace('{{' . $key . '}}', (string) $value, $body);
            $body = str_replace('{' . $key . '}', (string) $value, $body);
        }

        $plainBody = trim(preg_replace('/\s+/', ' ', strip_tags($body)));

        $logLine = sprintf(
            "[%s] To: %s | Subject: %s | Body: %s%s",
            date('Y-m-d H:i:s'),
            $recipient['email'],
            $subject,
            $plainBody,
            PHP_EOL
        );

        file_put_contents($logPath, $logLine, FILE_APPEND);
    }

    return true;
}
