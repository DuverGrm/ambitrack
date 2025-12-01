<?php
include_once "conexion1.php";

class reporte{

    public static function mostrarreporte(){
        $query = conexion1::ConexionBD()->prepare ("select * from reportes");
        $query->execute();
        $data = $query->fetchall();
        return $data;
    }

    public static function insertar(){

        $titulo = $_POST['tipo'];
        $fecha_reporte = $_POST['fecha'];
        $imagen = $_POST['imagen'];
        $descripcion = $_POST['mensaje'];
        $latitud = $_POST['latitud'];
        $longitud = $_POST['longitud'];

        $query = conexion1::ConexionBD()->prepare ("insert into resenas(tipo,fecha_reporte,imagen,descripcion,latitud,longitud) values(?,?,?,?,?,?)");

        $query->bindParam(1, $tipo,PDO::PARAM_STR);
        $query->bindParam(2, $fecha_reporte,PDO::PARAM_STR);
        $query->bindParam(3, $imagen,PDO::PARAM_STR);
        $query->bindParam(4, $descripcion,PDO::PARAM_STR);
        $query->bindParam(4, $latitud,PDO::PARAM_INT);
        $query->bindParam(4, $longitud,PDO::PARAM_INT);

        if($query->execute()){
            echo "Ingreso Correcto";
            // header("Location: ../testimonial.php");
        }
        else{
            echo "Ingreso Incorrecto";
            // header("Location: ../testimonial.php");
        }
    }
}

if (array_key_exists('enviar',$_POST)){
    reporte::insertar();
}
?>