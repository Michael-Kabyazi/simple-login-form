<?php
session_start();
require_once __DIR__."/../models/User.php";

class AuthController {
    public function register(){
        if(isset($_POST['register'])){
            $username = $_POST['username'];
            $password = $_POST['password'];
            $role = $_POST['role'];

            $userModel = new User();
            $registration_no = $userModel->registration($username, $password, $role);

            if($registration_no){
                echo "Registration Successful! Your Registration Number: ".$registration_no;
                echo '<br><a href="../views/login.php">Login Now</a>';
            } else {
                echo "Registration Failed!";
            }
        }
    }

    public function login(){
        if(isset($_POST['login'])){
            $registration_no = $_POST['registration_no'];
            $password = $_POST['password'];

            $userModel = new User();
            $user = $userModel->login($registration_no, $password);

            if($user){
                $_SESSION['user'] = $user;

                // RBAC redirect
                if($user['role'] == "doctor"){
                    header("Location: ../views/doctor_dashboard.php");
                    exit();
                } elseif($user['role'] == "patient"){
                    header("Location: ../views/patient_dashboard.php");
                    exit();
                }
            } else {
                echo "Invalid Registration Number or Password!";
            }
        }
    }
}

// Initialize controller
$auth = new AuthController();
$auth->register();
$auth->login();
?>