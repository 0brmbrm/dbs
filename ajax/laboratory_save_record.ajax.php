<?php
require_once "../controllers/laboratory.controller.php";
require_once "../models/laboratory.model.php";

class labRecord{
    public $trans_type; 
    public $code;
    public $abbr;
    public $description;
    public $category;
    public $atype;
    public $result;
    public $specimen;
    public $unit;
    public $price;
    public $remarks;

    public function saveLabRecord(){
        $trans_type = $this->trans_type;
        $code = $this->code;
        $abbr = $this->abbr;
        $description = $this->description;
        $category = $this->category;
        $atype = $this->atype;
        $result = $this->result;
        $specimen = $this->specimen;
        $unit = $this->unit;
        $price = $this->price;
        $remarks = $this->remarks;

        $data = array(
                "trans_type" => $trans_type,
                "code" => $_POST["code"],
                "abbr" => $abbr,
                "description" => $description,
                "category" => $category,
                "atype" => $atype,
                "result" => $result,
                "specimen" => $specimen,
                "unit" => $unit,
                "price" => $price,
                "remarks" => $remarks
            );

        if ($trans_type == 'New'){
            $answer = (new ControllerLaboratory)->ctrSaveLaboratory($data);
            echo $answer;
        }else{
            $answer = (new ControllerLaboratory)->ctrEditLaboratory($data);
            echo $answer;
        }
    }
}

$save_labrecord = new labRecord();

$save_labrecord -> trans_type = $_POST["trans_type"];
$save_labrecord -> code = $_POST["code"];
$save_labrecord -> abbr = $_POST["abbr"];
$save_labrecord -> description = $_POST["description"];
$save_labrecord -> category = $_POST["category"];
$save_labrecord -> atype = $_POST["atype"];
$save_labrecord -> result = $_POST["result"];
$save_labrecord -> specimen = $_POST["specimen"];
$save_labrecord -> unit = $_POST["unit"];
$save_labrecord -> price = $_POST["price"];
$save_labrecord -> remarks = $_POST["remarks"];


$save_labrecord -> saveLabRecord();