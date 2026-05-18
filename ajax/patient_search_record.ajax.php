<?php

require_once('../controllers/patientregistry.controller.php');
require_once('../models/patientregistry.model.php');    

class PatientInformation{
    public $patientid;
    public function getPatientInformation(){
        $patientid = $this->patientid;
        $answer = (new ControllerPatientRegistry)->ctrSearchPatient($patientid);
        echo json_encode($answer);
    }
}

if (isset($_POST["patientid"])){
    $searchPatient = new PatientInformation();
    $searchPatient -> patientid = $_POST["patientid"];
    $searchPatient -> getPatientInformation();
}