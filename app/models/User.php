<?php
require_once __DIR__."/../config/Database.php";

class User {
    private $conn;
    private $table = "users";

    public function __construct(){
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Generate automatic registration number
    public function generateRegistrationNo(){
        $query = "SELECT id FROM ".$this->table." ORDER BY id DESC LIMIT 1";
        $result = $this->conn->query($query);
        if(!$result) die("SQL Error: ".$this->conn->error);

        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $next = $row['id'] + 16;
        } else {
            $next = 16;
        }
        return "S4366/".str_pad($next,6,"0",STR_PAD_LEFT);
    }

    // Register new user
    public function registration($username, $password, $role){
        $registration_no = $this->generateRegistrationNo();
        $password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare(
            "INSERT INTO ".$this->table." (registration_no, username, password, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $registration_no, $username, $password, $role);

        if($stmt->execute()){
            return $registration_no; // return reg number
        } else {
            echo "Database Error: ".$stmt->error;
            return false;
        }
    }

    // Login user using registration_no
    public function login($registration_no, $password){
        $stmt = $this->conn->prepare(
            "SELECT * FROM ".$this->table." WHERE registration_no = ?"
        );
        $stmt->bind_param("s", $registration_no);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $user = $result->fetch_assoc();
            if(password_verify($password, $user['password'])){
                return $user;
            }
        }
        return false;
    }
}
?>