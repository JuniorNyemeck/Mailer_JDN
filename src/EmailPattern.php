<?php


    namespace Email_JDN;

    enum EmailPattern : String{


        case google = "@gmail.com";

        case yahoo = "@yahoo.com";

        case zoho = "@zoho.com";

        case outlook = "@outlook.com";

        case hotmail = "@hotmail.com";

        case mail = "@mail.com";

        case icloud = "@icloud.com";

        case gmx = "@gmx.com";

        case aol = "@aol.com";

        case yandex = "@yandex.com" | "@yandex.ru";



        public function isValid(String $emailTested) : bool{


            return match ($this) {
                EmailPattern::google => (preg_match('/^(?=.{6,30}$)[a-zA-Z0-9]+(?:\.[a-zA-Z0-9]+)*(\+[^@]*)?@gmail\.com$/', $emailTested)),

                EmailPattern::yahoo => (preg_match('/^[a-zA-Z0-9][a-zA-Z0-9._-]{3,31}@yahoo\.com$/', $emailTested)),

                EmailPattern::zoho => (preg_match('/^[a-zA-Z0-9][a-zA-Z0-9._-]{4,50}@zoho\.com$/', $emailTested)),

                EmailPattern::outlook => (preg_match('/^[a-zA-Z0-9][a-zA-Z0-9._-]{2,63}[a-zA-Z0-9]@(outlook|hotmail|live)\.com$/', $emailTested)),

                EmailPattern::hotmail => (preg_match('/^[a-zA-Z0-9][a-zA-Z0-9._-]{2,63}[a-zA-Z0-9]@(outlook|hotmail|live)\.com$/', $emailTested)),

                EmailPattern::mail => (preg_match('/^[a-zA-Z0-9][a-zA-Z0-9._-]{3,50}@mail\.com$/', $emailTested)),

                EmailPattern::icloud => (preg_match('/^[a-zA-Z0-9][a-zA-Z0-9.-]{1,18}[a-zA-Z0-9]@(icloud|me)\.com$/', $emailTested)),

                EmailPattern::gmx => (preg_match('/^[a-zA-Z][a-zA-Z0-9._-]{3,50}@gmx\.com$/', $emailTested)),

                EmailPattern::aol => (preg_match('/^[a-zA-Z][a-zA-Z0-9._-]{2,30}@aol\.com$/', $emailTested)),

                EmailPattern::yandex => (preg_match('/^[a-zA-Z0-9][a-zA-Z0-9._-]{3,30}@yandex\.(com|ru)$/', $emailTested)),
            };
        }

        public function toString() : string
        {
            return match ($this){
                     
                EmailPattern::google => "google",

                EmailPattern::yahoo => "yahoo",

                EmailPattern::zoho => "zoho",

                EmailPattern::outlook => "outlook",

                EmailPattern::hotmail => "hotmail",

                EmailPattern::mail => "mail",

                EmailPattern::icloud => "icloud",

                EmailPattern::gmx => "gmx",

                EmailPattern::aol => "aol",

                EmailPattern::yandex => "yandex"
        };

    }


    }

?>