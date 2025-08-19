<?php
if($actionsRequired){
    require_once "../core/mainModel.php";
}else{
    require_once "./core/mainModel.php";
}

class classModel extends mainModel {

    /*----------  Obtener clases de un docente ----------*/
    protected function get_clases_by_docente_model($teacherCode){
        $query = self::connect()->prepare("SELECT id, Nombre FROM clase WHERE CodigoDocente = :CodigoDocente ORDER BY Nombre ASC");
        $query->bindParam(":CodigoDocente", $teacherCode);
        $query->execute();
        return $query;
    }

    /*----------  Obtener todas las clases ----------*/
    protected function get_all_clases_model(){
        $query = self::connect()->prepare("SELECT id, Nombre FROM clase ORDER BY Nombre ASC");
        $query->execute();
        return $query;
    }
}
?>
