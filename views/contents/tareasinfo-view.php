<?php if($_SESSION['userType']=="Estudiante" || $_SESSION['userType']=="Docente"): ?>
    <div class="container-fluid">
        <div class="page-header">
            <h1 class="text-titles"><i class="zmdi zmdi-assignment zmdi-hc-fw"></i> Información de la tarea</h1>
        </div>
        <p class="lead">
            Bienvenido a la sección de actualización de las tareas. Aquí podrá actualizar la información de las tareas registradas en el sistema.
        </p>
    </div>

    <?php
    require_once "./controllers/taskController.php";

    $taskIns = new taskController();

    if (isset($_POST['task_id'])) {
        echo $taskIns->update_task_controller();
    }

    $code = explode("/", $_GET['views']);
    $data = $taskIns->get_task_data_controller($code[1]); // <-- Método corregido

    if ($data): // $data ya es un array asociativo
    ?>

        <p class="text-center">
            <a href="<?php echo SERVERURL; ?>tareaslist/" class="btn btn-info btn-raised btn-sm">
                <i class="zmdi zmdi-long-arrow-return"></i> Volver
            </a>
        </p>

        <div class="container-fluid">
            <div class="row">
                <div class="col-xs-12">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <h3 class="panel-title"><i class="zmdi zmdi-refresh"></i> Actualizar tarea</h3>
                        </div>
                        <div class="panel-body">
                            <form action="" method="POST" enctype="multipart/form-data" autocomplete="off">
                                <fieldset>
                                    <legend><i class="zmdi zmdi-assignment"></i> Datos de la tarea</legend><br>
                                    <input type="hidden" name="task_id" value="<?php echo $data['id']; ?>">

                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-xs-12 col-sm-6">
                                                <div class="form-group label-floating">
                                                    <label class="control-label">Título de la tarea *</label>
                                                    <input pattern=".{1,100}" class="form-control" type="text" name="titulo" value="<?php echo $data['Titulo']; ?>" required="" maxlength="100">
                                                </div>
                                            </div>

                                            <div class="col-xs-12 col-sm-6">
                                                <div class="form-group label-floating">
                                                    <label class="control-label">Fecha de entrega *</label>
                                                    <input class="form-control" type="date" name="fecha_entrega" value="<?php echo $data['FechaEntrega']; ?>" required>
                                                </div>
                                            </div>

                                            <div class="col-xs-12">
                                                <div class="form-group label-floating">
                                                    <label class="control-label">Descripción</label>
                                                    <textarea class="form-control" name="descripcion" rows="4"><?php echo $data['Descripcion']; ?></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </fieldset>

                                <p class="text-center">
                                    <button type="submit" class="btn btn-success btn-raised btn-sm"><i class="zmdi zmdi-refresh"></i> Guardar cambios</button>
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <p class="lead text-center">Lo sentimos, ocurrió un error inesperado</p>
<?php
    endif;
else:
    $logout2 = new loginController();
    echo $logout2->login_session_force_destroy_controller();
endif;
?>