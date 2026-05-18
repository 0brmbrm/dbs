<?php

require_once('../controllers/laboratory.controller.php');
require_once('../models/laboratory.model.php');    

class LaboratoryInformation{
    public $laboratoryid;
    public function getLaboratoryInformation(){
        $laboratoryid = $this->laboratoryid;
        $answer = (new ControllerLaboratory)->ctrSearchLaboratory($laboratoryid);
        echo json_encode($answer);
    }
}

if (isset($_POST["laboratoryid"])){
    $searchLaboratory = new LaboratoryInformation();
    $searchLaboratory -> laboratoryid = $_POST["laboratoryid"];
    $searchLaboratory -> getLaboratoryInformation();
}