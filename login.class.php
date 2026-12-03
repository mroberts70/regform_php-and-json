<?php

class LoginUser {

    // Class properties
    private $username;
    private $password;
    private $storage = "data.json";
    private $stored_users;

    public $error;
    public $success;


    // Class methods
    
    // Constructor
    public function __construct($username, $password) {

        $this->username = filter_var(trim($username), FILTER_SANITIZE_SPECIAL_CHARS);
        $this->password = filter_var(trim($password), FILTER_SANITIZE_SPECIAL_CHARS);

        $this->stored_users = json_decode(file_get_contents($this->storage), true);

        $this->login();
    }

    private function login(){

        foreach($this->stored_users as $user) {
            if($user['username'] == $this->username){
                if(password_verify($this->password, $user['password'])){
                    session_start();
                    $_SESSION['user'] = $this->username;
                    header("location: account.php");
                    exit();
                }
            }
        }
        return $this->error = "Wrong Username or Password. Try again, chump.";

    }






}

?>