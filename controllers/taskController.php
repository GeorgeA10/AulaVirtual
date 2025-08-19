<?php
if ($actionsRequired) {
    require_once "../models/taskModel.php";
} else {
    require_once "./models/taskModel.php";
}
class taskController extends taskModel
{

    /*----------  Submit Task ----------*/
    public function submit_task_controller()
    {
        $tareaID = self::clean_string($_POST['tarea_id']);
        $codigoEstudiante = $_SESSION['userCode'];

        if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] != 0) {
            return self::sweet_alert_single([
                "title" => "¡Archivo requerido!",
                "text" => "Debes seleccionar un archivo para subir",
                "type" => "error"
            ]);
        }

        $allowed = ['pdf', 'doc', 'docx', 'zip'];
        $fileName = $_FILES['archivo']['name'];
        $fileTmp  = $_FILES['archivo']['tmp_name'];
        $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowed)) {
            return self::sweet_alert_single([
                "title" => "¡Formato no permitido!",
                "text" => "Solo se permiten archivos PDF, DOC, DOCX o ZIP",
                "type" => "error"
            ]);
        }

        $newName = $codigoEstudiante . "_" . $tareaID . "_" . time() . "." . $fileExt;
        $uploadDir = "./assets/uploads/tareas/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if (!move_uploaded_file($fileTmp, $uploadDir . $newName)) {
            return self::sweet_alert_single([
                "title" => "¡Ocurrió un error!",
                "text" => "No se pudo subir el archivo, inténtalo nuevamente",
                "type" => "error"
            ]);
        }

        $fechaEntrega = date("Y-m-d H:i:s");
        $data = [
            "TareaID" => $tareaID,
            "CodigoEstudiante" => $codigoEstudiante,
            "Archivo" => $newName,
            "FechaEntrega" => $fechaEntrega
        ];

        if (self::check_submission_model($tareaID, $codigoEstudiante)) {
            if (self::update_submission_model($data)) {
                return self::sweet_alert_single([
                    "title" => "¡Entrega actualizada!",
                    "text" => "Has reemplazado tu entrega correctamente",
                    "type" => "success"
                ]);
            }
        } else {
            if (self::add_task_submission_model($data)) {
                return self::sweet_alert_single([
                    "title" => "¡Tarea enviada!",
                    "text" => "Tu entrega fue registrada correctamente",
                    "type" => "success"
                ]);
            }
        }

        return self::sweet_alert_single([
            "title" => "¡Ocurrió un error!",
            "text" => "No pudimos registrar tu entrega, inténtalo nuevamente",
            "type" => "error"
        ]);
    }
    /*----------  Update Task Controller ----------*/
    /*----------  Update Task Basic Controller ----------*/
    public function update_task_controller()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $taskId = self::clean_string($_POST['task_id']);
        $titulo = self::clean_string($_POST['titulo']);
        $descripcion = $_POST['descripcion'];
        $fecha_entrega = self::clean_string($_POST['fecha_entrega']);

        $data = [
            "id" => $taskId,
            "Titulo" => $titulo,
            "Descripcion" => $descripcion,
            "FechaEntrega" => $fecha_entrega
        ];

        if (self::update_task_basic_model($data)) {
            return self::sweet_alert_single([
                "title" => "¡Tarea actualizada!",
                "text" => "Los cambios se guardaron correctamente",
                "type" => "success"
            ]);
        } else {
            return self::sweet_alert_single([
                "title" => "¡Error!",
                "text" => "No se pudo actualizar la tarea, intente nuevamente",
                "type" => "error"
            ]);
        }
    }


    /*----------  Get Student Tasks ----------*/
    public function get_student_tasks_controller($codigoEstudiante)
    {
        $codigoEstudiante = self::clean_string($codigoEstudiante);
        return self::get_student_tasks_model($codigoEstudiante);
    }

    /*----------  Get Teacher Classes ----------*/
    public function get_teacher_classes_controller($codigoDocente)
    {
        $codigoDocente = self::clean_string($codigoDocente);
        return self::get_teacher_classes_model($codigoDocente);
    }
    public function create_task_controller()
    {
        $titulo = self::clean_string($_POST['titulo']);
        $descripcion = $_POST['descripcion'];
        $fecha_entrega = self::clean_string($_POST['fecha_entrega']);
        $clase_id = self::clean_string($_POST['clase_id']);

        // Obtener el código del docente desde la sesión
        if (session_status() === PHP_SESSION_NONE) session_start();
        $codigo_docente = $_SESSION['userCode'];

        // Validar que la clase seleccionada existe
        $query_clase = self::execute_single_query("SELECT id FROM clase WHERE id='$clase_id'");
        if ($query_clase->rowCount() == 0) {
            return self::sweet_alert_single([
                "title" => "¡Error!",
                "text" => "La clase seleccionada no existe",
                "type" => "error"
            ]);
        }

        // Manejar archivo adjunto
        $adjuntos = "";
        if (isset($_FILES['archivo']) && $_FILES['archivo']['name'] != "") {
            $AttMaxSize = 5120; // 5MB
            $AttDir = "./assets/uploads/tareas/";

            // Crear directorio si no existe
            if (!file_exists($AttDir)) {
                mkdir($AttDir, 0777, true);
            }

            $AttType = $_FILES['archivo']['type'];
            $AttSize = $_FILES['archivo']['size'];

            $allowedTypes = [
                "image/jpeg",
                "image/png",
                "application/pdf",
                "application/msword",
                "application/vnd.ms-powerpoint",
                "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                "application/vnd.openxmlformats-officedocument.presentationml.presentation"
            ];

            if (in_array($AttType, $allowedTypes)) {
                if (($AttSize / 1024) <= $AttMaxSize) {
                    $AttName = str_ireplace([",", " "], ["", "_"], $_FILES["archivo"]["name"]);
                    $AttName = time() . "_" . $AttName; // Agregar timestamp para evitar duplicados
                    $finalDir = $AttDir . $AttName;

                    if (file_exists($finalDir)) {
                        return self::sweet_alert_single([
                            "title" => "¡Error!",
                            "text" => "Ya existe un archivo con el nombre " . $AttName,
                            "type" => "error"
                        ]);
                    }

                    chmod($AttDir, 0777);
                    if (move_uploaded_file($_FILES["archivo"]['tmp_name'], $finalDir)) {
                        $adjuntos = $AttName;
                    } else {
                        return self::sweet_alert_single([
                            "title" => "¡Error!",
                            "text" => "No se pudo cargar el archivo adjunto",
                            "type" => "error"
                        ]);
                    }
                } else {
                    return self::sweet_alert_single([
                        "title" => "¡Error!",
                        "text" => "El archivo supera el límite de 5MB",
                        "type" => "error"
                    ]);
                }
            } else {
                return self::sweet_alert_single([
                    "title" => "¡Error!",
                    "text" => "Tipo de archivo no permitido",
                    "type" => "error"
                ]);
            }
        }

        // Preparar datos para insertar
        $data = [
            "Titulo" => $titulo,
            "Descripcion" => $descripcion,
            "FechaEntrega" => $fecha_entrega,
            "CodigoDocente" => $codigo_docente,
            "ClaseID" => $clase_id,
            "Adjuntos" => $adjuntos
        ];

        if (self::add_task_model($data)) {
            return self::sweet_alert_single([
                "title" => "¡Tarea creada!",
                "text" => "La tarea se creó exitosamente",
                "type" => "success"
            ]);
        } else {
            // Si falló, eliminar archivo si se subió
            if ($adjuntos != "" && file_exists($AttDir . $adjuntos)) {
                chmod($AttDir . $adjuntos, 0777);
                unlink($AttDir . $adjuntos);
            }

            return self::sweet_alert_single([
                "title" => "¡Error!",
                "text" => "No se pudo crear la tarea, intente nuevamente",
                "type" => "error"
            ]);
        }
    }

    /*----------  Get Teacher Created Tasks Controller ----------*/
    public function get_teacher_created_tasks_controller($codigoDocente, $page = 1, $records = 10)
    {
        $codigoDocente = self::clean_string($codigoDocente);
        return self::get_teacher_created_tasks_model($codigoDocente);
    }

    /*----------  Delete Task Controller ----------*/
    public function delete_task_controller($taskId)
    {
        $taskId = self::clean_string($taskId);

        // Obtener datos de la tarea antes de eliminar
        $taskData = self::get_task_data_model($taskId);

        if (self::delete_task_model($taskId)) {
            // Eliminar archivo adjunto si existe
            if ($taskData && $taskData['Adjuntos'] != "") {
                $AttDir = "./assets/uploads/tareas/";
                $filePath = $AttDir . $taskData['Adjuntos'];
                if (file_exists($filePath)) {
                    chmod($filePath, 0777);
                    unlink($filePath);
                }
            }

            return self::sweet_alert_single([
                "title" => "¡Tarea eliminada!",
                "text" => "La tarea fue eliminada exitosamente",
                "type" => "success"
            ]);
        } else {
            return self::sweet_alert_single([
                "title" => "¡Error!",
                "text" => "No se pudo eliminar la tarea",
                "type" => "error"
            ]);
        }
    }


    /*----------  Get Task Data Controller ----------*/
    public function get_task_data_controller($taskId)
    {
        $taskId = self::clean_string($taskId);
        return self::get_task_data_model($taskId);
    }

    /*----------  Get All Classes Controller ----------*/
    public function get_all_classes_controller()
    {
        return self::get_all_classes_model();
    }

    // También necesitas hacer público el método del modelo para poder usarlo desde AJAX
    // CAMBIAR en tu taskModel.php de protected a public:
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
}
