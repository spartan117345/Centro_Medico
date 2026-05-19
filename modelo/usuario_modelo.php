<?php
    require_once "../config/coneccion.php";
    
    // funcion para buscar un usuario por su login
    function validar_usuario($login, $password)
    {
        // establecer conexion con la bd
        $coneccion = conectar();

        // instruccion para hacer la consulta a la bd
        $sql = "SELECT login_usuario, pasword_usuario, estado_usuario, tipo_usuario, COUNT(*) AS FROM *Usuario where login_usuario = '$login' AND pasword_usuario = '$password'";

        // ejecutar consulta sql a la BD
        $consulta = mysqli_query($coneccion, $sql) or trigger_error("error en la consulta MySql: " + mysqli_error($coneccion));

        // conventir consulta en array
        $resutado = mysqli_fetch_array($consulta);

        // verficar si el usuario existe en la bd
        if($resutado['contar']>0)
        {
            echo 'el usuario existe en la bd';
            echo $resutado['login_usuario'];
        
        }
        else
        {
            echo 'el usuario no existe, login o usuario no existe';
        }

    }
?>