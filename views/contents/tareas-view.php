<?php
// Inicia la sesión solo si no está activa
if (session_status() === PHP_SESSION_NONE) session_start();

// Verificar que haya sesión y tipo de usuario
if (!isset($_SESSION['userType'])) {
    require_once "./controllers/loginController.php";
    $logout2 = new loginController();
    echo $logout2->login_session_force_destroy_controller();
    exit;
}

if ($_SESSION['userType'] === "Docente"):

    // Verificar que userCode esté definido
    $userCode = $_SESSION['userCode'] ?? null;
    if (!$userCode) {
        echo "<div class='alert alert-danger'>Error: no se ha definido el código del docente en la sesión.</div>";
        exit;
    }

    require_once "./controllers/taskController.php";

    $insTask = new taskController();

    // Procesar envío de formulario
    if (!empty($_POST['titulo']) && !empty($_POST['descripcion']) && !empty($_POST['clase_id'])) {
        echo $insTask->create_task_controller(); // ✅ CAMBIADO: usar create_task_controller
    }

    // Cargar TODAS las clases (sin filtrar por docente)
    $classes = $insTask->get_all_classes_controller(); // ✅ CAMBIADO: obtener todas las clases
?>

    <div class="container-fluid">
        <ul class="breadcrumb breadcrumb-tabs">
            <li class="active">
                <a href="<?php echo SERVERURL; ?>tareas/" class="btn btn-info">
                    <i class="zmdi zmdi-plus"></i> Nueva tarea
                </a>
            </li>
            <li>
                <a href="<?php echo SERVERURL; ?>tareaslist" class="btn btn-success">
                    <i class="zmdi zmdi-format-list-bulleted"></i> Lista de tareas
                </a>



            </li>
        </ul>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-xs-12">
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h3 class="panel-title"><i class="zmdi zmdi-assignment"></i> Crear nueva tarea</h3>
                    </div>
                    <div class="panel-body">
                        <form action="" method="POST" enctype="multipart/form-data" autocomplete="off">
                            <fieldset>
                                <legend><i class="zmdi zmdi-assignment-o"></i> Datos de la tarea</legend><br>
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-6">
                                            <div class="form-group label-floating">
                                                <label class="control-label">Título *</label>
                                                <input class="form-control" type="text" name="titulo" required maxlength="255" value="<?php echo $_POST['titulo'] ?? ''; ?>">
                                            </div>
                                        </div>
                                        <div class="col-xs-12 col-sm-6">
                                            <div class="form-group label-floating">
                                                <label class="control-label">Clase *</label>
                                                <select name="clase_id" class="form-control" required>
                                                    <option value="">-- Seleccione una clase --</option>
                                                    <?php
                                                    if (!empty($classes)):
                                                        foreach ($classes as $cls): ?>
                                                            <option value="<?php echo $cls['id']; ?>"
                                                                <?php echo (isset($_POST['clase_id']) && $_POST['clase_id'] == $cls['id']) ? 'selected' : ''; ?>>
                                                                <?php echo htmlspecialchars($cls['NombreClase']); ?>
                                                                (<?php echo date("d/m/Y", strtotime($cls['Fecha'])); ?>)
                                                            </option>
                                                        <?php endforeach;
                                                    else: ?>
                                                        <option value="" disabled>No tienes clases registradas</option>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xs-12">
                                            <div class="form-group label-floating">
                                                <label class="control-label">Descripción *</label>
                                                <textarea class="form-control" name="descripcion" rows="3" required><?php echo $_POST['descripcion'] ?? ''; ?></textarea>
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-sm-6">
                                            <div class="form-group label-floating">
                                                <label class="control-label">Fecha de entrega *</label>
                                                <input type="date" class="form-control" name="fecha_entrega"
                                                    required value="<?php echo $_POST['fecha_entrega'] ?? ''; ?>">
                                            </div>
                                        </div>

                                        <div class="col-xs-12 col-sm-6">
                                            <div class="form-group">
                                                <label class="control-label">Adjuntos (opcional)</label>
                                                <input type="file" name="archivo" class="form-control">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </fieldset>

                            <p class="text-center">
                                <button type="submit" class="btn btn-info btn-raised btn-sm">
                                    <i class="zmdi zmdi-floppy"></i> Guardar tarea
                                </button>
                            </p>
                        </form>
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