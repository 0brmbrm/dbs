<?php
class ControllerLaboratory{
	static public function ctrSaveLaboratory($data){
	   	$answer = (new ModelLaboratory)->mdlSaveLaboratory($data);
		return $answer;
	}

	static public function ctrEditLaboratory($data){
	   	$answer = (new ModelLaboratory)->mdlEditLaboratory($data);
		return $answer;
	}

	static public function ctrLaboratoryList(){
	   	$answer = (new ModelLaboratory)->mdlLaboratoryList(); 
		return $answer;
	}

	static public function ctrSearchLaboratory($laboratoryid){
	   	$answer = (new ModelLaboratory)->mdlSearchLaboratory($laboratoryid);
		return $answer;
	}
	
}