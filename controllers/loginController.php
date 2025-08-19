<?php
if ($actionsRequired) {
    require_once "../models/loginModel.php";
} else {
    require_once "./models/loginModel.php";
}

class loginController extends loginModel
{
    /* Controlador para iniciar sesion */
    public function login_session_start_controller()
    {
        $userName = self::clean_string($_POST['loginUserName']);
        $userPass = self::clean_string($_POST['loginUserPass']);

        $userPass = self::encryption($userPass);

        $data = [
            "Usuario" => $userName,
            "Clave" => $userPass
        ];

        if ($dataAccount = self::login_session_start_model($data)) {
            if ($dataAccount->rowCount() == 1) {
                $row = $dataAccount->fetch();

                // Iniciar sesión si no está iniciada
                if (session_status() === PHP_SESSION_NONE) session_start();

                $_SESSION['userName'] = $row['Usuario'];
                $_SESSION['userType'] = $row['Tipo'];
                $_SESSION['userCode'] = $row['Codigo']; // ✅ Cambiado a userCode
                $_SESSION['userPrivilege'] = $row['Privilegio'];
                $_SESSION['userToken'] = md5(uniqid(mt_rand(), true));

                if ($row['Tipo'] == "Administrador") {
                    $_SESSION['Avatar'] = "avatar-chef.png";
                    $url = SERVERURL . "dashboard/";
                } elseif ($row['Tipo'] == "Estudiante") {
                    $_SESSION['Avatar'] = ($row['Genero'] == "Masculino") ? "avatar-user-male.png" : "avatar-user-female.png";
                    $url = SERVERURL . "home/";
                } elseif ($row['Tipo'] == "Docente") {
                    $_SESSION['Avatar'] = ($row['Genero'] == "Masculino") ? "avatar-teacher-male.png" : "avatar-teacher-female.png";
                    $url = SERVERURL . "home/";
                }

                return '<script type="text/javascript"> window.location="' . $url . '"; </script>';
            } else {
                return self::sweet_alert_single([
                    "title" => "Ocurrió un error inesperado",
                    "text" => "El nombre de usuario y contraseña no son correctos",
                    "type" => "error"
                ]);
            }
        } else {
            return self::sweet_alert_single([
                "title" => "Ocurrió un error inesperado",
                "text" => "No se pudo realizar la petición",
                "type" => "error"
            ]);
        }
    }

    /* Controlador para destruir sesion */
    public function login_session_destroy_controller()
    {
        $token = $_POST['token'];
        if (session_status() === PHP_SESSION_NONE) session_start();

        $data = [
            "userName" => $_SESSION['userName'],
            "userToken" => $_SESSION['userToken'],
            "token" => $token
        ];

        if (self::login_session_destroy_model($data)) {
            return '<script type="text/javascript"> window.location="' . SERVERURL . 'login/"; </script>';
        } else {
            return self::sweet_alert_single([
                "title" => "Ocurrió un error inesperado",
                "text" => "No se pudo cerrar la sesión",
                "type" => "error"
            ]);
        }
    }

    /* Controlador para destruir sesion forzada */
    public function login_session_force_destroy_controller()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $token = $_SESSION['userToken'];
        $data = [
            "userName" => $_SESSION['userName'],
            "userToken" => $_SESSION['userToken'],
            "token" => $token
        ];

        if (self::login_session_destroy_model($data)) {
            return '<script type="text/javascript"> window.location="' . SERVERURL . 'login/"; </script>';
        } else {
            return self::sweet_alert_single([
                "title" => "Ocurrió un error inesperado",
                "text" => "No se pudo cerrar la sesión",
                "type" => "error"
            ]);
        }
    }

    /*=== Check Access Controller ====*/
    public function check_access($userToken, $userVar)
    {
        if (!isset($userToken) || !isset($userVar)) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            session_destroy();
            header("Location: " . SERVERURL . "login/");
            exit;
        }
    }
}
