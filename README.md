Email Microservice API (by JDN)

Un microservice PHP robuste et modulaire pour l'envoi d'emails via SMTP (Gmail, Outlook, etc.) avec support multi-fournisseurs et gestion des pièces jointes.


Supporte Gmail, Outlook et d'autres via une configuration dynamique.

Envoi de fichiers multiples via encodage Base64.

Authentification par clé d'API (X-API-KEY).

Système de tentatives automatiques (Retry) en cas d'échec SMTP.

Communication intégrale en JSON.


Installation


    ```bash
    git clone https://github.com/JuniorNyemeck/Mailer_JDN.git main 
  
    ```

    ```bash
    composer install phpmailer/phpmailer ^7.0
    ```



Utilisation (API)

Point d'entrée (Endpoint)
`POST /send`

En-têtes (Headers)

| Key | Value |
| :--- | :--- |
| Content-Type | application/json |

Corps de la requête (Body JSON)
json
{
    "api_key": "VOTRE_CLE_API",
    "provider": "google",
    "reciever": "destinataire@example.com",
    "subject": "Sujet de l'email",
    "message": "<h1>Bonjour !</h1><p>Ceci est un test.</p>",
    "attachments": [
        {
            "name": "document.pdf",
            "content": "BASE64_ENCODED_STRING_HERE"
        }
    ]
}

Réponses de l'API

Succès (200 OK)
json
{
    "status": "success",
    "message": "Email envoyé avec succès"
}


Erreur Client (401 Unauthorized)
json
{
    "status": "error",
    "message": "Clé d'API non valide"
}


Architecture
Le projet suit une structure **MVC/Service** pour une maintenance facile :

`EmailController` : Point d'entrée, gestion des requêtes/réponses.

`EmailService` : Logique d'envoi et intégration PHPMailer.

`EmailRepository` : Accès à la base de données.

`EmailModel` : Représentation des données de l'email.

