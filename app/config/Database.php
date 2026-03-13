<?php
class Database {
    private $hostname = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "login_system";

    public $conn;

    public function connect(){
        $this->conn = new mysqli($this->hostname, $this->username, $this->password, $this->database);
        if($this->conn->connect_error){
            die("Connection Failed: " . $this->conn->connect_error);
        }
        return $this->conn;
    }
}
?>