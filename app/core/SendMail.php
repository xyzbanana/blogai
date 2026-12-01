<?php
namespace App\Core;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


class SendMail {

    protected $subject ;
    protected $body ;
    public function send($email, $subject,$body) {
        $mail = new PHPMailer(true);
        $this->subject = $subject;
        $this->body = $body;

        try {
            $mail->isSMTP();                                            
            $mail->Host       = SMTP_HOST;                     
            $mail->SMTPAuth   = true;                                   
            $mail->Username   = SMTP_USER;             
            $mail->Password   = SMTP_PASS;                         
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         
            $mail->Port       = SMTP_PORT;                                    

            //Recipients
            $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
            $mail->addAddress($email);                                  

            $mail->isHTML(true);                                        
            $mail->Subject = $this->subject;
            $mail->Body    = $this->body;

            $mail->send();
            return 1;
        } catch (Exception $e) {
            error_log("Mailer Error: {$mail->ErrorInfo}");
            return false;
        }
    }
}
?>