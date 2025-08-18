<?php if($_SESSION['userType']=="Administrador"): ?>
<div class="container-fluid">
	<div class="page-header">
	  <h1 class="text-titles"><i class="zmdi zmdi-face zmdi-hc-fw"></i> Usuarios <small>(Docentes)</small></h1>
	</div>
	<p class="lead">
		En esta sección puede ver el listado de todos los docentes registrados en el sistema, puede actualizar datos o eliminar un docente cuando lo desee.
	</p>
</div>

<div class="container-fluid">
	<ul class="breadcrumb breadcrumb-tabs">
	  	<li class="active">
	  	<a href="<?php echo SERVERURL; ?>teacher/" class="btn btn-info">
	  		<i class="zmdi zmdi-plus"></i> Nuevo
	  	</a>
	  	</li>
	  	<li>
	  		<a href="<?php echo SERVERURL; ?>teacherlist/" class="btn btn-success">
	  			<i class="zmdi zmdi-format-list-bulleted"></i> Lista
	  		</a>
	  	</li>
	</ul>
</div>

<?php  
	require_once "./controllers/teacherController.php";
	$insTeacher = new teacherController();

	// Eliminar docente si se envió el formulario
	if(isset($_POST['teacherCode'])){
		echo $insTeacher->delete_teacher_controller($_POST['teacherCode']);
	}
?>

<div class="container-fluid">
	<div class="row">
		<div class="col-xs-12">
	  		<div class="panel panel-info">
			  	<div class="panel-heading">
			    	<h3 class="panel-title"><i class="zmdi zmdi-format-list-bulleted"></i> Lista de Docentes</h3>
			  	</div>
			  	<div class="panel-body">
					<div class="table-responsive">
						<?php
							$page = explode("/", $_GET['views']);
							echo $insTeacher->pagination_teacher_controller($page[1], 10);
						?>
					</div>
			  	</div>
			</div>
		</div>
	</div>
</div>

<?php 
else:
	$logout2 = new loginController();
    echo $logout2->login_session_force_destroy_controller(); 
endif;
?>
