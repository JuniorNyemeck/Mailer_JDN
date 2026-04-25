<?php

    namespace Email_JDN;

    const EMAIL_CONFIGURATION_MODEL = [

        "google" => [

                "smtpServer" => "smtp.gmail.com",

                "smtpPort" => 587 
        ],
        "yahoo" => [

                "smtpServer" => "smtp.mail.yahoo",

                "smtpPort" => 587 | 465
        ],
        "zoho" => [

                "smtpServer" => "smtp.zoho.com",

                "smtpPort" => 587 | 465
        ],
        "outlook" => [

                "smtpServer" => "smtp-mail.outlook.com",

                "smtpPort" => 587 
        ],
        "hotmail" => [

                "smtpServer" => "smtp-mail.outlook.com",

                "smtpPort" => 587 
        ],
        "mail" => [

                "smtpServer" => "smtp.mail.com",

                "smtpPort" => 587 
        ],
        "icloud" => [

                "smtpServer" => "smtp.mail.me.com",

                "smtpPort" => 587 
        ],
        "gmx" => [

                "smtpServer" => "mail.gmx.com",

                "smtpPort" => 587 
        ],
        "aol" => [

                "smtpServer" => "smtp.aol.com",

                "smtpPort" => 587 
        ],
        "yandex" => [

                "smtpServer" => "smtp.yandex.com",

                "smtpPort" => 465 
        ]
    ];




?>