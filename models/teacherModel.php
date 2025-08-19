<?php
if ($actionsRequired) {
	require_once "../core/mainModel.php";
} else {
	require_once "./core/mainModel.php";
}

class teacherModel extends mainModel
{

	/*----------  Add Teacher Model  ----------*/
	public function add_teacher_model($data)
	{
		$query = self::connect()->prepare("INSERT INTO docente(Codigo,Nombres,Apellidos,Email,Genero) VALUES(:Codigo,:Nombres,:Apellidos,:Email,:Genero)");
		$query->bindParam(":Codigo", $data['Codigo']);
		$query->bindParam(":Nombres", $data['Nombres']);
		$query->bindParam(":Apellidos", $data['Apellidos']);
		$query->bindParam(":Email", $data['Email']);
		$query->bindParam(":Genero", $data['Genero']);
		$query->execute();
		return $query;
	}


	/*----------  Data Teacher Model  ----------*/
	public function data_teacher_model($data)
	{
		if ($data['Tipo'] == "Count") {
			$query = self::connect()->prepare("SELECT Codigo FROM docente");
		} elseif ($data['Tipo'] == "Only") {
			$query = self::connect()->prepare("SELECT * FROM docente WHERE Codigo=:Codigo");
			$query->bindParam(":Codigo", $data['Codigo']);
		}
		$query->execute();
		return $query;
	}


	/*----------  Delete Teacher Model  ----------*/
	public function delete_teacher_model($code)
	{
		$query = self::connect()->prepare("DELETE FROM docente WHERE Codigo=:Codigo");
		$query->bindParam(":Codigo", $code);
		$query->execute();
		return $query;
	}
	/*----------  Get Classes by Teacher Model  ----------*/
	public function get_teacher_classes_model($codigoDocente)
	{
		$query = self::connect()->prepare(
			"SELECT * FROM clase WHERE CodigoDocente = :CodigoDocente ORDER BY NombreClase ASC"
		);
		$query->bindParam(":CodigoDocente", $codigoDocente);
		$query->execute();
		return $query->fetchAll();
	}


	/*----------  Update Teacher Model  ----------*/
	public function update_teacher_model($data)
	{
		$query = self::connect()->prepare("UPDATE docente SET Nombres=:Nombres,Apellidos=:Apellidos,Email=:Email,Genero=:Genero WHERE Codigo=:Codigo");
		$query->bindParam(":Nombres", $data['Nombres']);
		$query->bindParam(":Apellidos", $data['Apellidos']);
		$query->bindParam(":Email", $data['Email']);
		$query->bindParam(":Genero", $data['Genero']);
		$query->bindParam(":Codigo", $data['Codigo']);
		$query->execute();
		return $query;
	}
}
