<?php
require_once "connection.php";
class ModelTransaction{
    static public function mdlSaveTransactionRecord($data){
        $db = new Connection();
        $pdo = $db->connect();

        try {
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->beginTransaction();

            $transid = $pdo->prepare("            
                SELECT CONCAT('LT26', LPAD((COUNT(id)+1),5,'0')) as gen_id 
                FROM labtransaction
            ");
            $transid->execute();
            $transactionid = $transid->fetch(PDO::FETCH_ASSOC);
            $transactioncode = $transactionid['gen_id'];

            $check = $pdo->prepare("SELECT transid FROM labtransaction WHERE transid = :transactionid");
            $check->bindParam(":transactionid", $transactioncode, PDO::PARAM_STR);
            $check->execute();

            if($check->rowCount() > 0){
                $pdo->rollBack();
                return "existing";
            }

            $stmt = $pdo->prepare("
                INSERT INTO labtransaction(
                    transid, patientid, ttstatus, tttime,  ttdate, reqtype, refphys, remarks, encodedby
                ) VALUES (
                    :transactionid, :patientid, :tstatus, :ttime, :tdate, :reqtype, :refphys, :remarks, :encodedby
                )
            ");

            $stmt->bindParam(":transactionid", $transactioncode, PDO::PARAM_STR);
            $stmt->bindParam(":patientid", $data["patientid"], PDO::PARAM_STR);
            $stmt->bindParam(":ttime", $data["tttime"], PDO::PARAM_STR);
            $stmt->bindParam(":tstatus", $data["ttstatus"], PDO::PARAM_STR);
            $stmt->bindParam(":encodedby", $data["encodedby"], PDO::PARAM_STR);

            if (empty($data["ttdate"])) {
                $stmt->bindValue(":tdate", null, PDO::PARAM_NULL);
            } else {
                $stmt->bindValue(":tdate", $data["ttdate"], PDO::PARAM_STR);
            }

           
            $stmt->bindParam(":reqtype", $data["reqtype"], PDO::PARAM_STR);
            $stmt->bindParam(":refphys", $data["refphys"], PDO::PARAM_STR);
            $stmt->bindParam(":remarks", $data["remarks"], PDO::PARAM_STR);

            $stmt->execute();
            $pdo->commit();
            return $transactioncode;

        } catch (PDOException $e){
            $pdo->rollBack();
            // If duplicate entry error (MySQL error code 1062)
            if($e->errorInfo[1] == 1062){
                return "existing";
            }
            return "error";
        }
    }


}