<?php

require_once('../controllers/patientregistry.controller.php');
require_once('../models/patientregistry.model.php');

class patientList{
    public function displayPatientList(){
        $answer = (new ControllerPatientRegistry())->ctrPatientList();
        echo json_encode($answer);
    }
}

$patient_info = new patientList();
$patient_info -> displayPatientList();