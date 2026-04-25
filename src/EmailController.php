<?php

    namespace Email_JDN;

                
    require "./EmailService.php";

    use Email_JDN\EmailService;

    use Email_JDN\EmailRepository;

    class EmailController{


        public function Main() {
        
        header("Content-Type: application/json");
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: POST");
        header("Access-Control-Allow-Headers: Content-Type, X-API-KEY");

   
        $json = file_get_contents("php://input");
        $data = json_decode($json, true);

        if (!$data || !isset($data['api_key'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Données JSON invalides"]);
            return;
        }

        $key = $data['api_key'];


        if (!EmailRepository::validateApiKey($key)) {
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => "Clé d'API non valide"]);
            return;
        }

        $provider = $data['provider'] ?? 'google'; 
        $userData = EmailRepository::getUserData($provider, $key);


        $attachments_array = [];

        if (isset($data['attachments']) && is_array($data['attachments'])) {

            foreach ($data['attachments'] as $attachment) {
    
                if (isset($attachment['content'], $attachment['name'])) {
                    $attachments_array[] = [$attachment['content'], $attachment['name']];
                }
        
            }
        }

        try {
            $model = new EmailModel(
                $userData,
                $data['reciever'],
                $data['subject'],
                $data['message'],
                $attachments_array,
                $provider,
                [],
                ""
            );

            $emailService = new EmailService($model);
            
            if ($emailService->sendMail()) {
                echo json_encode(["status" => "success", "message" => "Email envoyé avec succès"]);
            } else {
                http_response_code(500);
                echo json_encode(["status" => "error", "message" => "Échec de l'envoi de l'email"]);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}  



?>