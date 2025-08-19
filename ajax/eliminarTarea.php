<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once "../controllers/taskController.php"; // Ajusta la ruta según tu estructura

$controller = new taskController();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tarea_id'])) {
    $taskId = $_POST['tarea_id'];

    // Solo docentes pueden eliminar sus tareas
    if ($_SESSION['userType'] === 'Docente') {
        echo $controller->delete_task_controller($taskId);
    } else {
        echo $controller->sweet_alert_single([
            "title" => "¡Error!",
            "text" => "No tienes permisos para eliminar esta tarea",
            "type" => "error"
        ]);
    }
} else {
    echo $controller->sweet_alert_single([
        "title" => "¡Error!",
        "text" => "Solicitud inválida",
        "type" => "error"
    ]);
}
