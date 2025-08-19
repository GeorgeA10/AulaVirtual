<?php
if ($peticionAjax) {
    require_once "../config/mainModel.php";
} else {
    require_once "./config/mainModel.php";
}

class tareaModel extends mainModel {

    /* ======= LISTAR TAREAS ======= */
    protected function listar_tareas_modelo() {
        $sql = "SELECT t.id, t.Titulo, t.Descripcion, t.FechaEntrega, 
                       d.NombreCompleto AS Docente, 
                       c.Nombre AS Clase, 
                       t.Adjuntos
                FROM tarea t
                INNER JOIN docente d ON t.CodigoDocente = d.Codigo
                INNER JOIN clase c ON t.ClaseID = c.id
                ORDER BY t.FechaEntrega ASC";
        $stmt = mainModel::connect()->prepare($sql);
        $stmt->execute();
        return $stmt;
    }
}
