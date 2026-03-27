<?php
include('../../Models/bd.php');
class Mascotas{
    //--------------------Insertar Mascotas---------------------------
    public static function InsertarMascota($datas)
    {
        //data -> sera un array con los datos a insertar
        $resp = 'false';
        //llamar conexion
        $cnx = BDatos::getDBConnection();
        //definir consulta
        $query = "INSERT INTO `mascotas`(`Nombre`, `Fecha_Rescate`, `Especie`, `Ruta_Foto`, `Apto_Adopcion`, `Comentario`)
        VALUES (:nombre,:fecha,:especie,:ruta,:adopcion,:comentario)";
        //preparar consulta
        $make = $cnx->prepare($query);
        $make->bindParam(':nombre', $datas['nombre']);
        $make->bindParam(':fecha', $datas['fecha']);
        $make->bindParam(':especie', $datas['especie']);
        $make->bindParam(':ruta', $datas['ruta']);
        $make->bindParam(':adopcion', $datas['adopcion']);
        $make->bindParam(':comentario', $datas['comentario']);

        //controlar el momento de la insercion
        try {
            $make->execute();
            $resp = true;
        } catch (Exception $e) {
            $resp = 'false';
            //insert / guardat el valor $e--> el error generado
        }
        return $resp;
    }

    //--------------------------Listar Mascotas---------------------
    public static function ListarMascotas()
    {
        $proy = null; //array a retornar
        $cnx = BDatos::getDBConnection(); //cadena de conexion
        $query = "SELECT * FROM `mascotas` ORDER BY `Id_Mascota`"; //consulta a ejecutar
        $make = $cnx->prepare($query); //prepara cadena de la consulta
        $make->execute(); //ejecutamos el select de la consulta

        $proy = $make->fetchAll(PDO::FETCH_ASSOC); //recibir coleccion de datos

        return $proy;
    }

    //--------------------- Muestra los datos de una mascota en concreto --------------------------------
    public static function idMascota($id)
    {
        $cnx = BDatos::getDBConnection(); // obtener la conexión a la base de datos
        $query = "SELECT * FROM mascotas WHERE Id_Mascota = :id"; // consulta 
        $make = $cnx->prepare($query); // preparar la consulta
        $make->bindParam(':id', $id, PDO::PARAM_INT); // vincular el parámetro
        $make->execute(); // ejecutar la consulta
        $proy = $make->fetch(PDO::FETCH_ASSOC); // obtener un único resultado
        return $proy;
    }


    //---------------------------------Modificar mascotas-------------------------------
    public static function ActualizarMascota($datas)
    {
        // data -> será un array con los datos a actualizar
        $resp = false;
        // llamar conexión
        $cnx = BDatos::getDBConnection();
        // definir consulta
        $query = "UPDATE mascotas SET Nombre = :nombre, Fecha_Rescate = :fecha, Especie = :especie, 
        Ruta_Foto=:ruta, Apto_Adopcion = :adopcion, Comentario = :comentario 
        WHERE Id_Mascota = :id";
        // preparar consulta
        $make = $cnx->prepare($query);
        $make->bindParam(':nombre', $datas['nombre']);
        $make->bindParam(':fecha', $datas['fecha']);
        $make->bindParam(':especie', $datas['especie']);
        $make->bindParam(':ruta', $datas['ruta']);
        $make->bindParam(':adopcion', $datas['adopcion']);
        $make->bindParam(':comentario', $datas['comentario']);
        $make->bindParam(':id', $datas['id'], PDO::PARAM_INT);
        // controlar el momento de la actualización
        try {
            $make->execute();
            $resp = true;
        } catch (Exception $e) {
            $resp = false;
            // registrar el error
            error_log($e->getMessage());
        }
        return $resp;
    }

}
?>