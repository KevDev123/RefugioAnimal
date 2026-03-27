<?php
include('../../Models/bd.php');

class Usuarios
{
    //--------------------Listado de Usuarios---------------------------
    public static function ListarUsuarios()
    {
        $proy = null; //array a retornar
        $cnx = BDatos::getDBConnection(); //cadena de conexion
        $query = "SELECT * FROM `Usuarios` ORDER BY `Id_Voluntario`"; //consulta a ejecutar
        $make = $cnx->prepare($query); //prepara cadena de la consulta
        $make->execute(); //ejecutamos el select de la consulta

        $proy = $make->fetchAll(PDO::FETCH_ASSOC); //recibir coleccion de datos

        return $proy;
    }

    //--------------------Verificar que existe el voluntario---------------------------
    public static function VerificarVoluntario($id)
    {
        $cnx = BDatos::getDBConnection(); //cadena de conexion
        $query = "SELECT * FROM `Voluntarios` WHERE Id_Voluntario = :id "; //consulta a ejecutar
        $make = $cnx->prepare($query); //prepara cadena de la consulta
        $make->bindParam(':id', $id);
        $make->execute(); //ejecutamos el select de la consulta

        if ($make->rowCount() > 0) {
            return true; // El ID del voluntario existe
        } else {
            return false; // El ID del voluntario no existe
        }
    }

    //--------------------Verificar que el voluntario no tenga dos usuarios---------------------------
    public static function VerificarUsuario($id)
    {
        $cnx = BDatos::getDBConnection(); //cadena de conexion
        $query = "SELECT * FROM `Usuarios` WHERE Id_Voluntario = :id "; //consulta a ejecutar
        $make = $cnx->prepare($query); //prepara cadena de la consulta
        $make->bindParam(':id', $id);
        $make->execute(); //ejecutamos el select de la consulta

        if ($make->rowCount() > 0) {
            return true; // El usuario para este voluntario existe
        } else {
            return false; // El usuario para este voluntario no existe
        }
    }

    //--------------------Insertar Usuarios---------------------------
    public static function InsertarUsuarios($datas)
    {
        //data -> sera un array con los datos a insertar
        $resp = 'false';
        //llamar conexion
        $cnx = BDatos::getDBConnection();
        //definir consulta
        $query = "INSERT INTO `usuarios`(`Usuario`, `Contrasena`, `Tipo_Usuario`, `Id_Voluntario`)
            VALUES (:Usuario, :Contrasena, :Tipo_Usuario, :Id_Voluntario)";
        //preparar consulta
        $make = $cnx->prepare($query);
        $make->bindParam(':Usuario', $datas['usuario']);
        $make->bindParam(':Contrasena', $datas['contrasena']);
        $make->bindParam(':Tipo_Usuario', $datas['tipo']);
        $make->bindParam(':Id_Voluntario', $datas['id']);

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

    //--------------------Eliminar Usuarios---------------------------
    public static function EliminarUsuario($id)
    {
        //data -> sera un array con los datos a insertar
        $resp = 'false';
        //llamar conexion
        $cnx = BDatos::getDBConnection();
        //definir consulta
        $query = "DELETE FROM `usuarios` WHERE Id_Voluntario = :id";
        //preparar consulta
        $make = $cnx->prepare($query);
        $make->bindParam(':id', $id);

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
}
