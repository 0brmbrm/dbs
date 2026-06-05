<?php
class ControllerTransaction{
    static public function ctrSaveTransactionRecord($data){
       	$answer = (new ModelTransaction)->mdlSaveTransactionRecord($data);
        return $answer;
    }
}