<?php
require_once "../controllers/transaction.controller.php";
require_once "../models/transaction.model.php";

class transactionRecord{
    public $transid;
    public $patientid;
    public $tstatus;
    public $tdate;
    public $ttime;
    public $reqtype;
    public $refphys;
    public $remarks;
    public $encodedby;

    public function saveTransactionRecord(){
        $transid = $this->transid;
        $patientid = $this->patientid;
        $tstatus = $this->tstatus;
        $tdate = $this->tdate;
        $ttime = $this->ttime;
        $reqtype = $this->reqtype;
        $refphys = $this->refphys;
        $remarks = $this->remarks;
        $encodedby = $this->encodedby;

        $data = array("transid"=>$transid,
                        "patientid"=>$patientid,
                        "tstatus"=>$tstatus,
                        "tdate"=>$tdate,
                        "ttime"=>$ttime,
                        "reqtype"=>$reqtype,
                        "refphys"=>$refphys,
                        "remarks"=>$remarks,
                        "encodedby"=>$encodedby);   

        $answer = (new ControllerTransaction)->ctrSaveTransactionRecord($data);
        echo $answer;
    }
}

$save_transaction = new transactionRecord();

$save_transaction -> transid = $_POST["transid"];
$save_transaction -> patientid = $_POST["patientid"];
$save_transaction -> tstatus = $_POST["tstatus"];
$save_transaction -> tdate = $_POST["tdate"];
$save_transaction -> ttime = $_POST["ttime"];
$save_transaction -> reqtype = $_POST["reqtype"];
$save_transaction -> refphys = $_POST["refphys"];
$save_transaction -> remarks = $_POST["remarks"];
$save_transaction -> encodedby = $_POST["encodedby"];
$save_transaction -> saveTransactionRecord();