<?php
if ($actionsRequired) {
    require_once "../core/mainModel.php";
} else { 
    require_once "./core/mainModel.php";
}

class loginModel extends mainModel {

    /* Modelo para iniciar sesion - Model to log in */
    public function login_session_start_model($data) {
        $query = self::connect()->prepare("SELECT * FROM cuenta WHERE Usuario=:Usuario AND Clave=:Clave");
        $query->bindParam(":Usuario", $data['Usuario']);
        $query->bindParam(":Clave", $data['Clave']);
        $query->execute();
        return $query;
    }

    /* Modelo para destruir sesion - Model to destroy session */
    public function login_session_destroy_model($data) {
        // Asegurarse de que la sesión esté iniciada
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!empty($data['userName']) && isset($data['userToken']) && $data['userToken'] === $data['token']) {
            // Limpiar todas las variables de sesión
            $_SESSION = [];

            // Destruir la sesión
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }

            session_destroy();
            return true;
        } else {
            return false;
        }
    }
}
