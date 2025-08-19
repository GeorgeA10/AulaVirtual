<?php
if ($peticionAjax) {
    require_once "../models/tareaModel.php";
} else {
    require_once "./models/tareaModel.php";
}

class tareaController extends tareaModel {

    /* ======= LISTAR TAREAS ======= */
    public function listar_tareas_controlador() {
        $consulta = tareaModel::listar_tareas_modelo();
        $datos = $consulta->fetchAll(PDO::FETCH_ASSOC);

        $tabla = "";

        foreach ($datos as $fila) {
            $tabla .= '
                <tr>
                    <td>'.$fila['id'].'</td>
                    <td>'.$fila['Titulo'].'</td>
                    <td>'.$fila['Descripcion'].'</td>
                    <td>'.$fila['FechaEntrega'].'</td>
                    <td>'.$fila['Docente'].'</td>
                    <td>'.$fila['Clase'].'</td>
                    <td>
                        '.(!empty($fila['Adjuntos']) 
                            ? '<a href="'.SERVERURL.'uploads/'.$fila['Adjuntos'].'" target="_blank">Ver</a>' 
                            : 'Sin adjunto').'
                    </td>
                </tr>
            ';
        }

        return $tabla;
    }
}
