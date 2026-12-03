<?php

class RegisterUser{

    // Class Properties
    private $username;
    private $raw_password;
    private $encrypted_password;

    public $error;
    public $success;

    private $storage = "data.json";
    private $stored_users;
    private $new_user; // array


    public function __construct($username, $password)
    {
        $this->username = filter_var(trim($username), FILTER_SANITIZE_SPECIAL_CHARS);
        $this->raw_password = filter_var(trim($password), FILTER_SANITIZE_SPECIAL_CHARS);

        $this->encrypted_password = password_hash($this->raw_password, PASSWORD_DEFAULT);

        $this->stored_users = json_decode(file_get_contents($this->storage), true); // true = array format

        $this->new_user = [
            "username" => $this->username,
            "password" => $this->encrypted_password
        ];

        if($this->checkFieldValues()){
            $this->insertUser();
        }
    }

    private function checkFieldValues(){
        if(empty($this->username) || empty($this->raw_password)){
            $this->error = "Both fields required!";
            return false;
        }
        elseif(empty($this->username) && empty($this->raw_password)){
            $this->error = "";
            return false;
        }
        else{
            return true;
        }
    }

    private function userNameExists(){
        foreach($this->stored_users as $user){
            if($this->username == $user['username']){
                $this->error = "Username taken. Try again.";
                return true;
            }
        }
        return false;
    }

    private function insertUser(){
        if($this->userNameExists() == FALSE){
            array_push($this->stored_users, $this->new_user);

            if(file_put_contents($this->storage, json_encode($this->stored_users, JSON_PRETTY_PRINT))){
                return $this->success = "Successfully Registered!";
            }
            else {
                return $this->error = "Epic Fail!";
            }
        }
    }



}

?>