<?php

require_once('../controllers/laboratory.controller.php');
require_once('../models/laboratory.model.php');

class laboratoryList{
    public function displayLaboratoryList(){
        $answer = (new ControllerLaboratory())->ctrLaboratoryList();
        echo json_encode($answer);
    }
}

$laboratory_info = new laboratoryList();
$laboratory_info -> displayLaboratoryList();