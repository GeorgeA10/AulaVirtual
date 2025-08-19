<?php
if ($actionsRequired) {
    require_once "../core/mainModel.php";
} else {
    require_once "./core/mainModel.php";
}

class taskModel extends mainModel
{

    /*----------  Add Task Submission ----------*/
    public function add_task_submission_model($data)
    {
        $query = self::connect()->prepare(
            "INSERT INTO entrega_tarea(TareaID, CodigoEstudiante, Archivo, FechaEntrega)
             VALUES(:TareaID, :CodigoEstudiante, :Archivo, :FechaEntrega)"
        );
        $query->bindParam(":TareaID", $data['TareaID']);
        $query->bindParam(":CodigoEstudiante", $data['CodigoEstudiante']);
        $query->bindParam(":Archivo", $data['Archivo']);
        $query->bindParam(":FechaEntrega", $data['FechaEntrega']);
        $query->execute();
        return $query;
    }

    /*----------  Check Existing Submission ----------*/
    public function check_submission_model($tareaID, $codigoEstudiante)
    {
        $query = self::connect()->prepare(
            "SELECT * FROM entrega_tarea WHERE TareaID=:TareaID AND CodigoEstudiante=:CodigoEstudiante"
        );
        $query->bindParam(":TareaID", $tareaID);
        $query->bindParam(":CodigoEstudiante", $codigoEstudiante);
        $query->execute();
        return $query->fetch(PDO::FETCH_ASSOC);
    }

    /*----------  Update Submission ----------*/
    public function update_submission_model($data)
    {
        $query = self::connect()->prepare(
            "UPDATE entrega_tarea 
             SET Archivo=:Archivo, FechaEntrega=:FechaEntrega 
             WHERE TareaID=:TareaID AND CodigoEstudiante=:CodigoEstudiante"
        );
        $query->bindParam(":Archivo", $data['Archivo']);
        $query->bindParam(":FechaEntrega", $data['FechaEntrega']);
        $query->bindParam(":TareaID", $data['TareaID']);
        $query->bindParam(":CodigoEstudiante", $data['CodigoEstudiante']);
        $query->execute();
        return $query;
    }

    /*----------  Get Student Tasks ----------*/
    public function get_student_tasks_model($codigoEstudiante)
    {
        $query = self::connect()->prepare(
            "SELECT t.id, t.Titulo, t.FechaEntrega 
             FROM tarea t
             INNER JOIN entrega_tarea et ON t.id = et.TareaID
             WHERE et.CodigoEstudiante=:CodigoEstudiante
             ORDER BY t.FechaEntrega ASC"
        );
        $query->bindParam(":CodigoEstudiante", $codigoEstudiante);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
    /*----------  Update Task (solo título, fecha y descripción) ----------*/
    public function update_task_basic_model($data)
    {
        $query = self::connect()->prepare(
            "UPDATE tarea 
         SET Titulo = :Titulo, Descripcion = :Descripcion, FechaEntrega = :FechaEntrega
         WHERE id = :ID"
        );
        $query->bindParam(":Titulo", $data['Titulo']);
        $query->bindParam(":Descripcion", $data['Descripcion']);
        $query->bindParam(":FechaEntrega", $data['FechaEntrega']);
        $query->bindParam(":ID", $data['id']);
        $query->execute();
        return $query;
    }

    /*----------  Add Task Model (para que docentes creen tareas) ----------*/
    public function add_task_model($data)
    {
        $query = self::connect()->prepare(
            "INSERT INTO tarea(Titulo, Descripcion, FechaEntrega, CodigoDocente, ClaseID, Adjuntos) 
         VALUES(:Titulo, :Descripcion, :FechaEntrega, :CodigoDocente, :ClaseID, :Adjuntos)"
        );
        $query->bindParam(":Titulo", $data['Titulo']);
        $query->bindParam(":Descripcion", $data['Descripcion']);
        $query->bindParam(":FechaEntrega", $data['FechaEntrega']);
        $query->bindParam(":CodigoDocente", $data['CodigoDocente']);
        $query->bindParam(":ClaseID", $data['ClaseID']);
        $query->bindParam(":Adjuntos", $data['Adjuntos']);
        $query->execute();
        return $query;
    }
    public function get_all_classes_model()
    {
        $query = self::connect()->prepare(
            "SELECT id, Titulo AS NombreClase, Fecha, Tutor 
         FROM clase 
         ORDER BY Fecha DESC, Titulo ASC"
        );
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
    public function get_teacher_classes_model($codigoDocente)
    {
        // Primero obtener el nombre completo del docente
        $queryDocente = self::connect()->prepare(
            "SELECT CONCAT(Nombres, ' ', Apellidos) AS NombreCompleto 
         FROM docente 
         WHERE Codigo = :Codigo"
        );
        $queryDocente->bindParam(":Codigo", $codigoDocente);
        $queryDocente->execute();
        $docente = $queryDocente->fetch(PDO::FETCH_ASSOC);

        if (!$docente) {
            return [];
        }

        // Ahora buscar las clases donde el Tutor contiene el nombre del docente
        $query = self::connect()->prepare(
            "SELECT id, Titulo AS NombreClase, Fecha, Tutor 
         FROM clase 
         WHERE Tutor LIKE :Tutor 
         ORDER BY Titulo ASC"
        );
        $nombreBusqueda = '%' . $docente['NombreCompleto'] . '%';
        $query->bindParam(":Tutor", $nombreBusqueda);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
    /*----------  Get Teacher Created Tasks ----------*/
    public function get_teacher_created_tasks_model($codigoDocente)
    {
        $query = self::connect()->prepare(
            "SELECT t.*, c.Titulo as ClaseTitulo 
         FROM tarea t 
         INNER JOIN clase c ON t.ClaseID = c.id 
         WHERE t.CodigoDocente = :CodigoDocente 
         ORDER BY t.FechaEntrega DESC"
        );
        $query->bindParam(":CodigoDocente", $codigoDocente);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    /*----------  Delete Task Model ----------*/
    public function delete_task_model($id)
    {
        $query = self::connect()->prepare("DELETE FROM tarea WHERE id = :ID");
        $query->bindParam(":ID", $id);
        $query->execute();
        return $query;
    }

    /*----------  Get Task Data Model ----------*/
    public function get_task_data_model($id)
    {
        $query = self::connect()->prepare(
            "SELECT t.*, c.Titulo as ClaseTitulo 
         FROM tarea t 
         INNER JOIN clase c ON t.ClaseID = c.id 
         WHERE t.id = :ID"
        );
        $query->bindParam(":ID", $id);
        $query->execute();
        return $query->fetch(PDO::FETCH_ASSOC);
    }

    /*----------  Update Task Model ----------*/
    public function update_task_model($data)
    {
        $query = self::connect()->prepare(
            "UPDATE tarea 
         SET Titulo = :Titulo, Descripcion = :Descripcion, FechaEntrega = :FechaEntrega, 
             ClaseID = :ClaseID, Adjuntos = :Adjuntos 
         WHERE id = :ID"
        );
        $query->bindParam(":Titulo", $data['Titulo']);
        $query->bindParam(":Descripcion", $data['Descripcion']);
        $query->bindParam(":FechaEntrega", $data['FechaEntrega']);
        $query->bindParam(":ClaseID", $data['ClaseID']);
        $query->bindParam(":Adjuntos", $data['Adjuntos']);
        $query->bindParam(":ID", $data['id']);
        $query->execute();
        return $query;
    }
}
