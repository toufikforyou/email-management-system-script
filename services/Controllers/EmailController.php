<?php
namespace Services\Controllers;

use Includes\Common\ReturnSmg;
use Services\Models\EmailModel;

class EmailController extends EmailModel
{
    protected function sendingEmail(string $subject, array $from, ?array $reply, array $to, ?array $cc, ?array $bcc, string $html): string
    {
        $result = $this->SendEmail($subject, $from, $reply, $to, $cc, $bcc, $html);


        if($result['success'] !== null && $result['success'] === 1)
        {
            // Response success message
            http_response_code(200);
            
            return ReturnSmg::return(1000, true, $result['result']);
        }

        // All error handler

        switch($result['error'])
        {
            case -1:
                http_response_code(500);
                
                $errorResponse = ReturnSmg::return(1053, false, '701: '.$result['result']);
                break;
            default:
                http_response_code(500);

                $errorResponse = ReturnSmg::return(1053, false, '702: '.$result['result']);
        }

        return $errorResponse;
    }
}