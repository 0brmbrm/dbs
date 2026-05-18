<?php
require_once "../controllers/patientregistry.controller.php";
require_once "../models/patientregistry.model.php";

class patientRegistry{
    public $trans_type; 
    public $encodedby;
    public $firstname;
    public $lastname;
    public $mi;
    public $extension;
    public $birthdate;
    public $gender;
    public $nationality;
    public $email;
    public $patientid;
    public $mobile;
    public $alternate;
    public $address;

    public function savePatientRegistry(){
        $trans_type = $this->trans_type;
        $encodedby = $this->encodedby;
        $firstname = $this->firstname;
        $lastname = $this->lastname;
        $mi = $this->mi;
        $extension = $this->extension;
        $birthdate = $this->birthdate;
        $gender = $this->gender;
        $nationality = $this->nationality;
        $email = $this->email;
        $patientid = $this->patientid;
        $mobile = $this->mobile;
        $alternate = $this->alternate;
        $address = $this->address;

        $data = array("firstname"=>$firstname,
                        "lastname"=>$lastname,
                        "mi"=>$mi,
                        "extension"=>$extension,
                        "birthdate"=>$birthdate,
                        "gender"=>$gender,
                        "nationality"=>$nationality,
                        "email"=>$email,
                        "patientid"=>$patientid,
                        "mobile"=>$mobile,
                        "alternate"=>$alternate,
                        "address"=>$address,
                        "encodedby"=>$encodedby);   

        if ($trans_type == 'New'){
            $answer = (new ControllerPatientRegistry)->ctrSavePatientRegistry($data);
            echo $answer;
        }else{
            $answer = (new ControllerPatientRegistry)->ctrEditPatientRegistry($data);
            echo $answer;
        }
    }
}

$save_patientregistry = new patientRegistry();

$save_patientregistry -> trans_type = $_POST["trans_type"];
$save_patientregistry -> encodedby = $_POST["encodedby"];
$save_patientregistry -> firstname = $_POST["firstname"];
$save_patientregistry -> lastname = $_POST["lastname"];
$save_patientregistry -> mi = $_POST["mi"];
$save_patientregistry -> extension = $_POST["extension"];
$save_patientregistry -> birthdate = $_POST["birthdate"];
$save_patientregistry -> gender = $_POST["gender"];
$save_patientregistry -> nationality = $_POST["nationality"];
$save_patientregistry -> email = $_POST["email"];
$save_patientregistry -> patientid = $_POST["patientid"];
$save_patientregistry -> mobile = $_POST["mobile"];
$save_patientregistry -> alternate = $_POST["alternate"];
$save_patientregistry -> address = $_POST["address"];

$save_patientregistry->savePatientRegistry();