<?php
if($actionsRequired){
	require_once "../models/classModel.php";
}else{
	require_once "./models/classModel.php";
}

class classController extends classModel {

	// Listado paginado de clases
	public function pagination_class_controller($Pagina, $Registros){
		$Pagina = self::clean_string($Pagina);
		$Registros = self::clean_string($Registros);
		$Pagina = ($Pagina>0) ? floor($Pagina) : 1;
		$Inicio = ($Pagina>0) ? (($Pagina * $Registros)-$Registros) : 0;

		$Datos = self::execute_single_query("SELECT * FROM clase ORDER BY Fecha DESC LIMIT $Inicio,$Registros");
		$Datos = $Datos->fetchAll();

		$Total = self::execute_single_query("SELECT * FROM clase")->rowCount();
		$Npaginas = ceil($Total/$Registros);

		return ['datos'=>$Datos,'total'=>$Total,'npag'=>$Npaginas,'inicio'=>$Inicio];
	}

	// Obtener clases de un docente
	public function get_clases_by_docente($codigoDocente){
		$query = self::execute_single_query("SELECT * FROM clase WHERE TutorCodigo=:Codigo ORDER BY Fecha DESC");
		$query->bindParam(":Codigo",$codigoDocente);
		$query->execute();
		return $query->fetchAll();
	}
}
?>
