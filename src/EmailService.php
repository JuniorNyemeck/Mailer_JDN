<?php

namespace Email_JDN;

require './EmailConfiguration.php';
require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use Email_JDN\EmailConfiguration;

class EmailService {

    private EmailModel $email;
    private EmailConfiguration $configuration;

    public function __construct(EmailModel $email)
    {
        $this->email = $email;
        $this->configuration = new EmailConfiguration($email);
    }

  
    public function sendMail() : bool 
    {
        $maxTries = 3; 
        $try = 0;
        $lastErrorMessage = "";

        while ($try < $maxTries) {
            
        $try++; 

            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();                                      
                $mail->Host       = $this->configuration->smtpServer;                    
                $mail->SMTPAuth   = $this->configuration->getSmtpAuth();                        
                $mail->Username   = $this->email->getEmailUser()->getEmail();        
                $mail->Password   = $this->email->getEmailUser()->getPassword();    
                $mail->SMTPSecure = $this->configuration->getSmtpSecure();     
                $mail->Port       = $this->configuration->smtpPort;                              
                $mail->CharSet    = $this->configuration->charset;

                $mail->setFrom($this->email->getEmailUser()->getEmail(), $this->email->getEmailUser()->getUsername()); 
                $mail->addAddress($this->email->getReciever()); 

                $mail->isHTML(true);                                  
                $mail->Subject = $this->email->getSubject();        
                $mail->Body    = $this->email->getMessage(); 
                $mail->AltBody = html_entity_decode(strip_tags($this->email->getMessage())); 

                foreach ($this->email->getAttachments() as $value) {
                    $base64Content = $value[0];
                    $fileName = $value[1];
                    
                    $binaryContent = base64_decode($base64Content);
                    
                    $mail->addStringAttachment($binaryContent, $fileName);
                }

                $mail->send();
                
                return true; 

            } catch (Exception $e) {
                $lastErrorMessage = $mail->ErrorInfo;
                
                if ($try < $maxTries) {
                    sleep(1);
                }
            }
        }

        throw new \Exception("Échec de l'envoi après $maxTries tentatives. Erreur SMTP : " . $lastErrorMessage);
    }
}
?>