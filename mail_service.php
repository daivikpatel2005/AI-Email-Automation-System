<?php

require_once "config.php";

require_once "PHPMailer/src/PHPMailer.php";
require_once "PHPMailer/src/SMTP.php";
require_once "PHPMailer/src/Exception.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendEmail($name, $email, $subject, $body)
{
    static $sentEmails = [];

    // ❌ Prevent duplicate emails in same run
    if (in_array($email, $sentEmails)) {
        return "Skipped (Duplicate)";
    }

    $mail = new PHPMailer(true);

    try {

        // SMTP CONFIG
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;

        // Encryption auto-detect
        if (SMTP_PORT == 465) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } else {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        }

        $mail->Port = SMTP_PORT;
        $mail->Timeout = 15;

        // Sender & Receiver
        $mail->setFrom(SMTP_USER, MODEL_NAME);
        $mail->addAddress($email, $name);
        $mail->addReplyTo(SMTP_USER, MODEL_NAME);

        // Content
        $mail->isHTML(false); // keep plain text for better deliverability
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->CharSet = 'UTF-8';

        // OPTIONAL DEBUG (uncomment if needed)
        // $mail->SMTPDebug = 2;

        // Send mail
        if ($mail->send()) {

            $sentEmails[] = $email;

            // ✅ Random delay to avoid spam detection
            sleep(rand(5, 12));

            return "Sent";
        } else {
            return "Failed: " . $mail->ErrorInfo;
        }

    } catch (Exception $e) {
        return "Error: " . $mail->ErrorInfo;
    }
}