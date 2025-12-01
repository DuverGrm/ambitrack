<?php

class conexion1{
    public static function ConexionBD(){
        $host = 'localhost';
        $dbname = 'ambitrack1';
        $username = 'root';
        $password = '';

        try{
            $conn = new PDO ("mysql:host=$host;port=3306;dbname=$dbname",$username,$password);
            // echo "se conecto a la base de datos";
        }

        catch(PDOException $pe){
            die ("No se logor conectar a la base de datos" .$pe->getMessage());
        }
        return $conn;
    }

    public static function Cerrar() {
    $conex = conexio1::ConexionBD().close();
    return $conex;
}
}

?>