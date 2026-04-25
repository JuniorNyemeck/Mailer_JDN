<?php

    namespace Email_JDN;


    class EmailUser{


        private string $username = "";

        private string $email = "";

        private string $password = "";

        public function getPassword() : string{

            return $this->password;
        }
            
        public function getUsername() : string{

            return $this->username;
        }

        public function getEmail() : string{

            return $this->email;
        }



        public function __construct(string $username, string $email, string $password)
        {

        
            $this->username = $username;

            $this->email = $email;

            $this->password = $password;
        }

    }



?>