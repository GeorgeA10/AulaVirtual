<?php if($_SESSION['userType']=="Docente"): ?>
<div class="container-fluid">
    <div class="page-header">
        <h1 class="text-titles"><i class="zmdi zmdi-assignment zmdi-hc-fw"></i> Tareas <small>(Lista)</small></h1>
    </div>
    <p class="lead">
        En esta sección puede ver el listado de todas las tareas registradas por usted, puede actualizar datos o eliminar una tarea cuando lo desee.
    </p>
</div>

<div class="container-fluid">
    <ul class="breadcrumb breadcrumb-tabs">
        <li class="active">
            <a href="<?php echo SERVERURL; ?>tareas/" class="btn btn-info">
                <i class="zmdi zmdi-plus"></i> Nueva
            </a>
        </li>
        <li>
            <a href="<?php echo SERVERURL; ?>tareaslist/" class="btn btn-success">
                <i class="zmdi zmdi-format-list-bulleted"></i> Lista
            </a>
        </li>
    </ul>
</div>

<?php  
require_once "./controllers/taskController.php";
$insTask = new taskController();

// Manejo de eliminación vía POST
if(isset($_POST['taskId'])){
    echo $insTask->delete_task_controller($_POST['taskId']);
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-xs-12">
            <div class="panel panel-success">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="zmdi zmdi-format-list-bulleted"></i> Lista de Tareas</h3>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <?php
                        $tareas = $insTask->get_teacher_created_tasks_controller($_SESSION['userCode']);
                        if(!empty($tareas)):
                        ?>
                        <table class="table table-hover text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Título</th>
                                    <th>Clase</th>
                                    <th>Fecha Entrega</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $contador=1; foreach($tareas as $tarea): ?>
                                <tr>
                                    <td><?php echo $contador; ?></td>
                                    <td><?php echo htmlspecialchars($tarea['Titulo']); ?></td>
                                    <td><?php echo htmlspecialchars($tarea['ClaseTitulo']); ?></td>
                                    <td><?php echo date("d/m/Y", strtotime($tarea['FechaEntrega'])); ?></td>
                                    <td>
                                        <a href="<?php echo SERVERURL; ?>tareasinfo/<?php echo $tarea['id']; ?>/" class="btn btn-success btn-raised btn-xs">
                                            <i class="zmdi zmdi-edit"></i> Editar
                                        </a>
                                        <form action="" method="POST" style="display:inline-block;">
                                            <input type="hidden" name="taskId" value="<?php echo $tarea['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-raised btn-xs">
                                                <i class="zmdi zmdi-delete"></i> Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php $contador++; endforeach; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                            <div class="alert alert-info text-center">
                                <i class="zmdi zmdi-info"></i>
                                No has creado ninguna tarea aún. 
                                <a href="<?php echo SERVERURL; ?>tareas/" class="btn btn-info btn-sm">
                                    <i class="zmdi zmdi-plus"></i> Crear primera tarea
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
else:
    require_once "./controllers/loginController.php";
    $logout2 = new loginController();
    echo $logout2->login_session_force_destroy_controller(); 
endif;
?>
