<?php
include_once "conexion1.php";

class reseña{

    public static function mostrarreseñas(){
        $query = conexion1::ConexionBD()->prepare ("select * from resenas");
        $query->execute();
        $data = $query->fetchall();
        return $data;
    }

    public static function insertar(){

        $nombre_reseña = $_POST['nombre'];
        $reseña = $_POST['reseña'];
        $correo = $_POST['correo'];
        $puntuacion = $_POST['puntos'];

        $query = conexion1::ConexionBD()->prepare ("insert into resenas(nombre_reseña,reseña,correo,puntuacion) values(?,?,?,?)");

        $query->bindParam(1, $nombre_reseña,PDO::PARAM_STR);
        $query->bindParam(2, $reseña,PDO::PARAM_STR);
        $query->bindParam(3, $correo,PDO::PARAM_STR);
        $query->bindParam(4, $puntuacion,PDO::PARAM_STR);

        if($query->execute()){
            // echo "Ingreso Correcto";
            header("Location: ../testimonial.php");
        }
        else{
            // echo "Ingreso Incorrecto";
            header("Location: ../testimonial.php");
        }
    }
}

if (array_key_exists('enviar',$_POST)){
    reseña::insertar();
}
?>