<?php
include('../../Models/Usuarios.php');

class HistorialMedico
{
    //--------------------------Listar Historial de Medico---------------------
    public static function ListarHistorialMedico($idMascota)
    {
        $proy = null; //array a retornar
        $cnx = BDatos::getDBConnection(); //cadena de conexion
        $query = "SELECT HM.Id_Historial, HM.Id_Voluntario, V.Nombre_Voluntario, V.Apellido_Voluntario,  
                HM.Tipo_Consulta, HM.Fecha_Consulta, HM.Descripcion 
                from Historial_Medico HM 
                Inner join Voluntarios V ON HM.Id_Voluntario = V.Id_Voluntario 
                Inner join Mascotas M ON HM.Id_Mascota = M.Id_Mascota
                WHERE HM.Id_Mascota = :idMascota
                ORDER BY `Id_Historial`"; //consulta a ejecutar
        $make = $cnx->prepare($query); //prepara cadena de la consulta
        $make->bindParam(':idMascota', $idMascota);
        $make->execute(); //ejecutamos el select de la consulta

        $proy = $make->fetchAll(PDO::FETCH_ASSOC); //recibir coleccion de datos

        return $proy;
    }

    //--------------------Insertar Historial Medico---------------------------
    public static function InsertarEntradaHistorial($datas)
    {
        //data -> sera un array con los datos a insertar
        $resp = 'false';
        //llamar conexion
        $cnx = BDatos::getDBConnection();
        //definir consulta
        $query = "INSERT INTO `historial_medico`(`Id_Voluntario`, `Id_Mascota`, 
            `Tipo_Consulta`, `Fecha_Consulta`, `Descripcion`)
            VALUES (:idVol, :idMasc, :tipo, :fecha, :descripcion)";
        //preparar consulta
        $make = $cnx->prepare($query);
        $make->bindParam(':idVol', $datas['idVol']);
        $make->bindParam(':idMasc', $datas['idMasc']);
        $make->bindParam(':fecha', $datas['fecha']);
        $make->bindParam(':tipo', $datas['tipo']);
        $make->bindParam(':descripcion', $datas['descripcion']);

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

    //--------------------- Muestra los datos de una entrada en concreto --------------------------------
    public static function idEntrada($id)
    {
        $cnx = BDatos::getDBConnection(); // obtener la conexión a la base de datos
        $query = "SELECT * FROM historial_medico WHERE Id_Historial = :id"; // consulta 
        $make = $cnx->prepare($query); // preparar la consulta
        $make->bindParam(':id', $id, PDO::PARAM_INT); // vincular el parámetro
        $make->execute(); // ejecutar la consulta
        $proy = $make->fetch(PDO::FETCH_ASSOC); // obtener un único resultado
        return $proy;
    }

    //---------------------------------Actualizar Historial Medico-------------------------------
    public static function ActualizarEntradaHistorial($datas)
    {
        // data -> será un array con los datos a actualizar
        $resp = false;
        // llamar conexión
        $cnx = BDatos::getDBConnection();
        // definir consulta
        $query = "UPDATE historial_medico SET Id_Voluntario = :idVol, Id_Mascota = :idMasc,
        Tipo_Consulta=:tipo, Fecha_Consulta = :fecha, Descripcion = :descripcion
        WHERE Id_Historial = :idHist";
        // preparar consulta
        $make = $cnx->prepare($query);
        $make->bindParam(':idVol', $datas['idVol']);
        $make->bindParam(':idMasc', $datas['idMasc']);
        $make->bindParam(':fecha', $datas['fecha']);
        $make->bindParam(':tipo', $datas['tipo']);
        $make->bindParam(':descripcion', $datas['descripcion']);
        $make->bindParam(':idHist', $datas['idHist'], PDO::PARAM_INT);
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
