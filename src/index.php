<?php

require ".\EmailController.php";

require "../vendor/autoload.php";

use Email_JDN\EmailController;


$requestUri = $_SERVER['REQUEST_URI'];

if (strpos($requestUri, '/send') !== false) {
 

    $controller = new EmailController();

    
    $controller->Main();
}
else {

    header("Content-Type: application/json");
    
    http_response_code(404);
    
    echo json_encode(["error" => "Endpoint non trouvé"]);
}