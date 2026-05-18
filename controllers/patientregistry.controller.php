<?php
class ControllerPatientRegistry{
	static public function ctrSavePatientRegistry($data){
	   	$answer = (new ModelPatientRegistry)->mdlSavePatientRegistry($data);
		return $answer;
	}

	static public function ctrEditPatientRegistry($data){
	   	$answer = (new ModelPatientRegistry)->mdlEditPatientRegistry($data);
		return $answer;
	}

	static public function ctrPatientList(){
	   	$answer = (new ModelPatientRegistry)->mdlPatientList(); 
		return $answer;
	}

	static public function ctrSearchPatient($patientid){
	   	$answer = (new ModelPatientRegistry)->mdlSearchPatient($patientid);
		return $answer;
	}
}