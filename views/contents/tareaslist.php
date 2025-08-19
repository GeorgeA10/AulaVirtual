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

if($_SESSION['userType']=="Administrador" || $_SESSION['userType']=="Docente"): 
?>

<div class="container-fluid">
    <div class="page-header">
        <h1 class="text-titles"><i class="zmdi zmdi-assignment zmdi-hc-fw"></i> Tareas <small>(Listado)</small></h1>
    </div>
    <p class="lead">
        En esta sección puede ver el listado de todas las tareas registradas en el sistema, puede actualizar datos o eliminar una tarea cuando lo desee.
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
    
    // Verificar que userCode esté definido
    $userCode = $_SESSION['userCode'] ?? null;
    if (!$userCode) {
        echo "<div class='alert alert-danger'>Error: no se ha definido el código del usuario en la sesión.</div>";
        exit;
    }
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-xs-12">
            <div class="panel panel-success">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="zmdi zmdi-format-list-bulleted"></i> Lista de tareas</h3>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <?php
                        if($_SESSION['userType'] == "Docente") {
                            // Para docentes: mostrar solo sus tareas creadas
                            $tareas = $insTask->get_teacher_created_tasks_controller($userCode);
                            
                            if (!empty($tareas)) {
                                echo '
                                <table class="table table-hover text-center">
                                    <thead>
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th class="text-center">Título</th>
                                            <th class="text-center">Clase</th>
                                            <th class="text-center">Fecha Entrega</th>
                                            <th class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
                                
                                $contador = 1;
                                foreach($tareas as $tarea) {
                                    echo '
                                    <tr>
                                        <td>'.$contador.'</td>
                                        <td>'.htmlspecialchars($tarea['Titulo']).'</td>
                                        <td>'.htmlspecialchars($tarea['ClaseTitulo']).'</td>
                                        <td>'.date("d/m/Y", strtotime($tarea['FechaEntrega'])).'</td>
                                        <td>
                                            <a href="'.SERVERURL.'tareainfo/'.$tarea['id'].'/" class="btn btn-success btn-raised btn-xs">
                                                <i class="zmdi zmdi-edit"></i> Editar
                                            </a>
                                            <button onclick="confirmarEliminar('.$tarea['id'].')" class="btn btn-danger btn-raised btn-xs">
                                                <i class="zmdi zmdi-delete"></i> Eliminar
                                            </button>
                                        </td>
                                    </tr>';
                                    $contador++;
                                }
                                
                                echo '
                                    </tbody>
                                </table>';
                            } else {
                                echo '<div class="alert alert-info text-center">
                                        <i class="zmdi zmdi-info"></i>
                                        No has creado ninguna tarea aún. 
                                        <a href="'.SERVERURL.'tareas/" class="btn btn-info btn-sm">
                                            <i class="zmdi zmdi-plus"></i> Crear primera tarea
                                        </a>
                                      </div>';
                            }
                            
                        } elseif($_SESSION['userType'] == "Administrador") {
                            // Para administradores: mostrar todas las tareas
                            // Necesitarás crear un método para obtener todas las tareas
                            echo '<div class="alert alert-warning text-center">
                                    <i class="zmdi zmdi-settings"></i>
                                    Vista de administrador en desarrollo
                                  </div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmación para eliminar -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Confirmar eliminación</h4>
            </div>
            <div class="modal-body">
                ¿Está seguro de que desea eliminar esta tarea? Esta acción no se puede deshacer.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmDelete">Eliminar</button>
            </div>
        </div>
    </div>
</div>

<script>
let tareaIdToDelete = null;

function confirmarEliminar(tareaId) {
    tareaIdToDelete = tareaId;
    $('#confirmDeleteModal').modal('show');
}

document.getElementById('btnConfirmDelete').addEventListener('click', function() {
    if (tareaIdToDelete) {
        // Crear formulario para enviar la eliminación
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo SERVERURL; ?>ajax/eliminarTarea.php';
        
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'tarea_id';
        input.value = tareaIdToDelete;
        
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
});
</script>

<?php
else:
    require_once "./controllers/loginController.php";
    $logout2 = new loginController();
    echo $logout2->login_session_force_destroy_controller();
endif;
?>