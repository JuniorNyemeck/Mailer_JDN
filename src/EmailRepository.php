<?php


    namespace Email_JDN;

    require './EmailUser.php';
    
    require './ConnexionToDb.php';

    use ConnexionToDb;

    use Email_JDN\EmailUser;

    class EmailRepository{
      

        public static function validateApiKey(string $api_key) : bool{


            return true;
        }

        public static function getUserData(string $provider, $api_key) : EmailUser | false {
            $connector = new ConnexionToDb();
            $connexion = $connector->getConnection();

            $sql = "SELECT s.username, s.email, p.password 
                    FROM sender as s 
                    INNER JOIN password as p ON s.id = p.sender_id 
                    WHERE p.provider = :provider AND s.api_key = :api_key 
                    LIMIT 1";

            $query = $connexion->prepare($sql);
            $query->execute([
                ':provider' => $provider,
                ':api_key'  => $api_key
            ]);

            $data = $query->fetch(\PDO::FETCH_ASSOC);

            if ($data) {
                $user = new EmailUser($data['username'], $data['email'], $data['password']);
                
                return $user;
            }

            return false;
        }


    }



?>