<?php
include('../../Models/bd.php');
class Voluntarios{
    //--------------------------Listar Voluntarios---------------------
    public static function ListarVoluntarios()
    {
        $proy = null; //array a retornar
        $cnx = BDatos::getDBConnection(); //cadena de conexion
        $query = "SELECT * FROM `Voluntarios` ORDER BY `Id_Voluntario`"; //consulta a ejecutar
        $make = $cnx->prepare($query); //prepara cadena de la consulta
        $make->execute(); //ejecutamos el select de la consulta

        $proy = $make->fetchAll(PDO::FETCH_ASSOC); //recibir coleccion de datos

        return $proy;
    }

    //--------------------Insertar Mascotas---------------------------
    public static function InsertarVoluntarios($datas)
    {
        //data -> sera un array con los datos a insertar
        $resp = 'false';
        //llamar conexion
        $cnx = BDatos::getDBConnection();
        //definir consulta
        $query = "INSERT INTO `voluntarios`(`Nombre_Voluntario`, `Apellido_Voluntario`, 
            `DUI`, `Genero`, `Telefono`, `Fecha_Nacimiento`, `Direccion`)
            VALUES (:nombre, :apellido, :dui, :genero, :telefono, :fecha_nacimiento, :direccion)";
        //preparar consulta
        $make = $cnx->prepare($query);
        $make->bindParam(':nombre', $datas['nombre']);
        $make->bindParam(':apellido', $datas['apellido']);
        $make->bindParam(':dui', $datas['dui']);
        $make->bindParam(':genero', $datas['genero']);
        $make->bindParam(':telefono', $datas['telefono']);
        $make->bindParam(':fecha_nacimiento', $datas['fecha_nacimiento']);
        $make->bindParam(':direccion', $datas['direccion']);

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

    //--------------------- Muestra los datos de un voluntario en concreto --------------------------------
    public static function idVoluntario($id)
    {
        $cnx = BDatos::getDBConnection(); // obtener la conexión a la base de datos
        $query = "SELECT * FROM voluntarios WHERE Id_Voluntario  = :id"; // consulta 
        $make = $cnx->prepare($query); // preparar la consulta
        $make->bindParam(':id', $id, PDO::PARAM_INT); // vincular el parámetro
        $make->execute(); // ejecutar la consulta
        $proy = $make->fetch(PDO::FETCH_ASSOC); // obtener un único resultado
        return $proy;
    }
    
    //---------------------------------Modificar Voluntarios-------------------------------
    public static function ActualizarVoluntarios($datas)
    {
        // data -> será un array con los datos a actualizar
        $resp = false;
        // llamar conexión
        $cnx = BDatos::getDBConnection(); 
        // definir consulta
        $query = "UPDATE voluntarios SET Nombre_Voluntario = :nombre, Apellido_Voluntario = :apellido, DUI = :dui, 
        Genero=:genero, Telefono = :telefono, Fecha_Nacimiento = :fecha_nacimiento, Direccion = :direccion
        WHERE Id_Voluntario = :id";
        // preparar consulta
        $make = $cnx->prepare($query);
        $make->bindParam(':nombre', $datas['nombre']);
        $make->bindParam(':apellido', $datas['apellido']);
        $make->bindParam(':dui', $datas['dui']);
        $make->bindParam(':genero', $datas['genero']);
        $make->bindParam(':telefono', $datas['telefono']);
        $make->bindParam(':fecha_nacimiento', $datas['fecha_nacimiento']);
        $make->bindParam(':direccion', $datas['direccion']);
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