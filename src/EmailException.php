<?php

    namespace Email_JDN;

    use Exception;

    class EmailException extends Exception{


        public string $fileName;

        public int $lineOfException;

        public string $helpMessage;


        private static array $previousCommonEmailException = [
            ""
        ];

        public function __construct(string $message, ?string $fileName="", ?int $lineOfException=null, ?string $helpMessage="")
        {

            $message_to_show =  "Unfortunately an error was occured : $message" ;      
        }


    }


?>