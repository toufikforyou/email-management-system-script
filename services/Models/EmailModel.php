<?php

namespace Services\Models;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EmailModel
{
    protected function SendEmail(string $subject, array $from, ?array $reply, array $too, ?array $cc, ?array $bcc, string $html): ?array
    {
        //Create an instance; passing `true` enables exceptions
        $mail = new PHPMailer(true);

        try {
            //Server settings
            // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                       //Enable verbose debug output
            $mail->isSMTP();                                                //Send using SMTP
            $mail->Host       = 'mail.sopnolikhi.com';                      //Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                       //Enable SMTP authentication
            $mail->Username   = 'support@sopnolikhi.com';                   //SMTP username
            $mail->Password   = '4f$UXt,PAlz2';                             //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;                //Enable implicit TLS encryption
            $mail->Port       = 465;                                        //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

            // Recipients
            $mail->setFrom($from['email'] ?? 'support@sopnolikhi.com', $from['name'] ?? 'SL Support');

            // Set reply to infomations
            if ($reply !== null) {
                $mail->addReplyTo($reply['email'] ?? 'no-reply@sopnolikhi.com', $reply['name'] ?? 'no-reply');
            }

            // set to email recipients
            foreach ($too as $to) {
                $mail->addAddress($to['email'], $to['name']);
            }

            // Set cc email recipients
            if ($cc !== null) {
                foreach ($cc as $ccc) {
                    $mail->addCC($ccc['email'], $ccc['name']);
                }
            }

            // Set bcc email recipients
            if ($bcc !== null) {
                foreach ($bcc as $bc) {
                    $mail->addBCC($bc['email'], $bc['name']);
                }
            }

            //Attachments
            // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
            // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name



            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = $subject ?? '';
            $mail->Body    = $html ?? 'No message found';
            $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

            $mail->send();



            $response = array('success' => 1, 'result' => 'Email has been send');
        } catch (Exception $e) {
            $response = array('error' => -1, 'result' => 'Email has been send');
        }

        return $response;
    }
}