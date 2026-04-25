<?php


    namespace Email_JDN;

    require '../vendor/autoload.php';
    
    require './EmailConfigurationModel.php';

    require './EmailModel.php';

    use Email_JDN\EmailModel;
    use PHPMailer\PHPMailer\PHPMailer;

    class EmailConfiguration{
       
        public string $smtpServer = "";
        
        public int $smtpPort = 0;
        
        public string $smtpUser = "";
        
        public string $smtpPass = "";

        public string $charset = "UTF-8";

        private  string $smtpSecure = PHPMailer::ENCRYPTION_STARTTLS;  

        private  bool $smtpAuth = true;


        public function getSmtpAuth() : bool
        {
                return $this->smtpAuth;
        }


        public function getSmtpSecure() : string{

            return $this->smtpSecure;
        }


        

        public function setConfigurationWith(EmailModel $email, ?string $charset = "UTF-8"){

            $provider = (string)$email->getEmailProvider()->toString();

            $this->smtpServer = EMAIL_CONFIGURATION_MODEL[$provider]["smtpServer"];

            $this->smtpPort = EMAIL_CONFIGURATION_MODEL[$provider]["smtpPort"];

            $this->smtpUser = $email->getEmailUser()->getEmail();

            $this->smtpPass = $email->getEmailUser()->getPassword($provider);

            $this->charset = $charset;
        }


        


        public function __construct(EmailModel $email)
        {
            $this->setConfigurationWith($email);
        }
        
    }


?>