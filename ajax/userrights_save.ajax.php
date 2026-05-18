<?php
require_once "../controllers/userrights.controller.php";
require_once "../models/userrights.model.php";

class userRights{
    public $empid; 
    public $username;
    public $password;

    public function saveCredentials(){
        $empid = $this->empid;
        $username = $this->username;
        $password = $this->password;

        $data = array(
            "empid"=>$empid,
            "username"=>$username,
            "password"=>$password
        );

        $answer = (new ControllerUserRights)->ctrEditCredentials($data);
        echo $answer;
    }
}

$save_credentials = new  userRights();

$save_credentials -> empid = $_POST["empid"];
$save_credentials -> username = $_POST["username"];
$save_credentials -> password = $_POST["password"];
$save_credentials -> saveCredentials();