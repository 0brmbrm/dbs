<?php

require_once('../controllers/userrights.controller.php');
require_once('../models/userrights.model.php');    

class UserRightsInformation{
    public $empid;
    public function getUserRights(){
        $empid = $this->empid;
        $answer = (new ModelUserRights)->mdlGetUserCredentials($empid);
        echo json_encode($answer);
    }
}

if (isset($_POST["empid"])){
    $searchUser = new UserRightsInformation();
    $searchUser -> empid = $_POST["empid"];
    $searchUser -> getUserRights();
}

if (isset ($_POST["username"]) && isset ($_POST["password"])){
    $username = $_POST["username"];
    $password = $_POST["password"];

    $answer = (new ModelUserRights)->mdlUserRights($username, $password);
    if ($answer) {
        echo json_encode(["status" => 'ok']);
    }else {
        echo json_encode(["status" => 'invalid']);
    }
}