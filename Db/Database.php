<?php
interface Connect{
    public function connect();
}

class Database implements Connect{
    private static $instance = null;
    private $db;

    private function __construct()
    {
        $hostdbname = 'mysql:host=localhost;dbname=chessjs';
        $username = 'root';
        $password = '';

        try{
            $this->db = new PDO($hostdbname,$username,$password);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch(PDOException $e){
            echo "Error ". $e->getMessage();
        }
    }

    public static function getInstance(){
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function connect()
    {
        return $this->db;
    }
}
?>