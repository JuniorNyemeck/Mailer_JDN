<?php



class ConnexionToDb {

    private $pdo;
    private $host;
    private $port;
    private $dbname;
    private $user;
    private $password;
    private $charset = 'utf8';

    public function __construct() {
        
        $this->host     = '127.126.125.124';
        $this->port     =  '5432';
        $this->dbname   =  'macabo';
        $this->user     =  'postgres';
        $this->password =  'rooting';
    }

    public function getConnection(): PDO {
        if ($this->pdo === null) {
            try {
                
                $dsn = "pgsql:host={$this->host};port={$this->port};dbname={$this->dbname};charset={$this->charset}";

                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        
                    PDO::ATTR_EMULATE_PREPARES   => false,                   
                    PDO::ATTR_PERSISTENT         => false                    
                ];

                $this->pdo = new PDO($dsn, $this->user, $this->password, $options);

                $this->pdo->exec("SET NAMES '{$this->charset}'");

            } catch (PDOException $e) {

                die("Erreur de connexion PostgreSQL : " . $e->getMessage());

            }
        }

        return $this->pdo;
    }

    public function closeConnection(): void {
        $this->pdo = null;
    }
}




?>  