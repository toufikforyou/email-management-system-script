<?php
namespace Controllers\Request;

use Includes\Common\ReturnSmg;
use Includes\Email\SendEmail;

class Email
{
    public static function send($param): void
    {
        // Retrieve the JSON data from the request body
        $json_data = file_get_contents('php://input');

        // Parse the JSON data into an associative array
        $data = json_decode($json_data, true);

        if(empty($data['subject']) || empty($data['body']))
        {
            http_response_code(400);

            echo ReturnSmg::return(1050, false, '701: From and to field is empty!');

            exit();
        }

        // TODO:: Validation input first
        $email = new SendEmail($data);

        echo $email->emailSend();
    }
}