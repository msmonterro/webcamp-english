<?php

namespace Classes;

use PHPMailer\PHPMailer\PHPMailer;

class Email {

    public $email;
    public $name;
    public $token;
    
    public function __construct($email, $name, $token)
    {
        $this->email = $email;
        $this->name = $name;
        $this->token = $token;
    }

    public function sendConfirmation() {

        // Create a new PHPMailer object
        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = $_ENV['EMAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Port = $_ENV['EMAIL_PORT'];
        $mail->Username = $_ENV['EMAIL_USER'];
        $mail->Password = $_ENV['EMAIL_PASS'];
    
        $mail->setFrom('accounts@devwebcamp.com');
        $mail->addAddress($this->email, $this->name);
        $mail->Subject = 'Confirm Your Account';

        // Set HTML format
        $mail->isHTML(TRUE);
        $mail->CharSet = 'UTF-8';

        $content = '<html>';
        $content .= "<p><strong>Hello " . $this->name . "</strong>, You have successfully registered your account at DevWebCamp, but you still need to confirm it.</p>";
        $content .= "<p>Click here: <a href='" . $_ENV['HOST'] . "/confirmar-cuenta?token=" . $this->token . "'>Confirm Account</a></p>";       
        $content .= "<p>If you did not create this account, you can ignore this message.</p>";
        $content .= '</html>';

        $mail->Body = $content;

        // Send the email
        $mail->send();
    }

    public function sendInstructions() {

        // Create a new PHPMailer object
        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = $_ENV['EMAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Port = $_ENV['EMAIL_PORT'];
        $mail->Username = $_ENV['EMAIL_USER'];
        $mail->Password = $_ENV['EMAIL_PASS'];
    
        $mail->setFrom('accounts@devwebcamp.com');
        $mail->addAddress($this->email, $this->name);
        $mail->Subject = 'Reset Your Password';

        // Set HTML format
        $mail->isHTML(TRUE);
        $mail->CharSet = 'UTF-8';

        $content = '<html>';
        $content .= "<p><strong>Hello " . $this->name . "</strong>, You requested to reset your password. Please click the following link to proceed.</p>";
        $content .= "<p>Click here: <a href='" . $_ENV['HOST'] . "/reestablecer?token=" . $this->token . "'>Reset Password</a></p>";        
        $content .= "<p>If you did not request this change, you can ignore this message.</p>";
        $content .= '</html>';

        $mail->Body = $content;

        // Send the email
        $mail->send();
    }
}
