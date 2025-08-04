<?php
namespace Includes\Email;

use Includes\Common\ReturnSmg;
use Reflector;
use Services\Controllers\EmailController;

class SendEmail extends EmailController
{
    private string $subject;
    private ?array $from; // not nullable check condition
    private ?array $reply;
    private ?array $to; // not nullable check condition
    private ?array $cc;
    private ?array $bcc;
    private string $body;

    public function __construct($param)
    {
        $this->subject = trim($param['subject']);
        $this->from = $param['from'];
        $this->reply = $param['reply'];
        $this->to = $param['to'];
        $this->cc = $param['cc'];
        $this->bcc = $param['bcc'];
        $this->body = trim($param['body']);
    }

    public function emailSend(): string
    {

        if($this->from === null)
        {
            http_response_code(400);
            
            return ReturnSmg::return(1050, false, '701: From feild is\'t null');
        }

        if($this->to === null)
        {
            http_response_code(400);
            
            return ReturnSmg::return(1050, false, '701: To feild is\'t null');
        }


        return $this->sendingEmail($this->subject, $this->from, $this->reply, $this->to, $this->cc,  $this->bcc, $this->body);
    }
}