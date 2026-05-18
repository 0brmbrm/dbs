<?php
require_once "connection.php";
class ModelLaboratory{
    static public function mdlSaveLaboratory($data){
        $db = new Connection();
        $pdo = $db->connect();
        
        try{
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->beginTransaction();

            $lab_code = $pdo->prepare("
                SELECT CONCAT('A', LPAD((COUNT(id)+1),4,'0')) as gen_id 
                FROM assays
            ");
            $lab_code->execute();
            $code = $lab_code->fetch(PDO::FETCH_ASSOC);
            $labcode = $code['gen_id'];

            $check = $pdo->prepare("SELECT code FROM assays WHERE code = :labcode");
            $check->bindParam(":labcode", $labcode, PDO::PARAM_STR);
            $check->execute();

            if($check->rowCount() > 0){
                $pdo->rollBack();
                return "existing";
            }

             $stmt = $pdo->prepare("
                INSERT INTO assays(
                    code, abbr, description, category, atype, result, specimen, unit, price, remarks
                ) VALUES (
                    :code, :abbr, :description, :category, :atype, :result, :specimen, :unit, :price, :remarks
                )
            ");

            $stmt->bindParam(":code", $labcode, PDO::PARAM_STR);
            $stmt->bindParam(":abbr", $data["abbr"], PDO::PARAM_STR);
            $stmt->bindParam(":description", $data["description"], PDO::PARAM_STR);
            $stmt->bindParam(":category", $data["category"], PDO::PARAM_STR);
            $stmt->bindParam(":atype", $data["atype"], PDO::PARAM_STR);
            $stmt->bindParam(":result", $data["result"], PDO::PARAM_STR);
            $stmt->bindParam(":specimen", $data["specimen"], PDO::PARAM_STR);
            $stmt->bindParam(":unit", $data["unit"], PDO::PARAM_STR);
            $stmt->bindParam(":price", $data["price"], PDO::PARAM_STR);
            $stmt->bindParam(":remarks", $data["remarks"], PDO::PARAM_STR);

            $stmt->execute();
            $pdo->commit();
            return $labcode;

        }catch(PDOException $e){
            $pdo->rollBack();
            // If duplicate entry error (MySQL error code 1062)
            if($e->errorInfo[1] == 1062){
                return "existing";
            }
            return "error";
        }
    }   

    static public function mdlEditLaboratory($data){
    $stmt = (new Connection)->connect()->prepare("  
        UPDATE assays SET 
            abbr = :abbr,
            description = :description,
            category = :category,
            atype = :atype,
            result = :result,
            specimen = :specimen,
            unit = :unit,
            price = :price,
            remarks = :remarks
        WHERE code = :code
    ");

    $stmt->bindParam(":abbr", $data["abbr"], PDO::PARAM_STR);
    $stmt->bindParam(":description", $data["description"], PDO::PARAM_STR);
    $stmt->bindParam(":category", $data["category"], PDO::PARAM_STR);
    $stmt->bindParam(":atype", $data["atype"], PDO::PARAM_STR);
    $stmt->bindParam(":result", $data["result"], PDO::PARAM_STR);
    $stmt->bindParam(":specimen", $data["specimen"], PDO::PARAM_STR);
    $stmt->bindParam(":unit", $data["unit"], PDO::PARAM_STR);
    $stmt->bindParam(":price", $data["price"], PDO::PARAM_STR);
    $stmt->bindParam(":remarks", $data["remarks"], PDO::PARAM_STR);
    $stmt->bindParam(":code", $data["code"], PDO::PARAM_STR);

    return $stmt->execute();
    }

    // static public function mdlLaboratoryList(){
    //     if (empty($_POST["search_category"])) {
    //         $stmt = (new Connection)->connect()->prepare("SELECT * FROM assays");
    //     }else{
    //         $search_category = $_POST["search_category"];
    //         $stmt = (new Connection)->connect()->prepare("SELECT * FROM assays WHERE category = :search_category");
    //         $stmt->bindParam(":search_category", $search_category, PDO::PARAM_STR);
    //     }
    //     $stmt->execute();
    //     return $stmt->fetchAll();
    //     $stmt->null();
    //     return $stmt;
    // }

    

    static public function mdlLaboratoryList(){
        $stmt = (new Connection)->connect()->prepare("SELECT * FROM assays");
        $stmt->execute();
        return $stmt->fetchAll();
        $stmt->null();
        return $stmt;
    }

    static public function mdlSearchLaboratory($code){
        $stmt = (new Connection)->connect()->prepare(
            "SELECT * FROM assays WHERE code = :code"
        );

        $stmt->bindParam(":code", $code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
        $stmt=null;
        return $result;
    }

}