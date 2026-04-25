<?php

    namespace Email_JDN;

    require "./EmailPattern.php";

    require "./EmailException.php";

    require "./EmailUser.php";

    use Email_JDN\EmailPattern;

    use Email_JDN\EmailException;

    use Email_JDN\EmailUser;

    class EmailModel{

        private EmailPattern $emailProvider = EmailPattern::google;

        private EmailUser $emailUser;

        private string $reciever;

        private string $subject;

        private string $message;

        private array $attachments = [

        ];

        private array $additional_headers = [];

        private string $additional_params = "";

        private static int $limitTries = 10;

        
        public function getEmailProvider() : EmailPattern{

            return $this->emailProvider;
        } 

        public function getEmailUser() : EmailUser{

            return $this->emailUser;

        }

        public function getSubject() : string{

            return $this->subject;
        }

        public function getReciever() : string{

            return $this->reciever;
        }

        public function getMessage() : string{

            return $this->message;
        }

        public function getAdditionalHeaders() : Array{

            return $this->additional_headers;
        }

        public function getAdditionalParams() : string{

            return $this->additional_params;
        }

        public function getLimitTries() : int{

            return EmailModel::$limitTries;
        }

        public function getAttachments() : array
                {
                        return $this->attachments;
                }   
        
        public function providerVerification($emailProvider){

            $dectedProvider = null;

            foreach (EmailPattern::cases() as $pattern) {
                
                if($pattern->isValid($this->emailUser->getEmail()) and $pattern->isValid($this->reciever)){
                    
                    $dectedProvider = $pattern;
                }
            }    
            
            try {

                $this->emailProvider = isset($emailProvider)? EmailPattern::tryFrom(strtolower($emailProvider)) : $dectedProvider;

            } catch (\Email_JDN\EmailException $ee) {
                
                throw new EmailException("provider of emails expected but not given are unknown or are not the same for reciever and sender");
            }
            

        }


        public function __construct(EmailUser $emailUser, string $reciever, string $subject, string $message, ?array $attachments = [], ?string $emailProvider = "@gmail.com", ?array $additional_headers = [], ?string $additional_params = "")
        {
            $this->emailUser = $emailUser;

            $this->reciever = $reciever;

            $this->subject = $subject;

            $this->message = $message;

            $this->providerVerification($emailProvider);

            $this->attachments = $attachments;

            if (isset($additional_headers) and !empty($additional_headers)) {
                
                $this->additional_headers = $additional_headers;
            }

            
            if (isset($additional_params) and !empty($additional_params)) {
                
                $this->additional_params = $additional_params;
            }
        }
        
    

        
    }