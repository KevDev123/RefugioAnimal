<?php
include('../../Models/bd.php');
class Adopciones
{
    //--------------------------Listar Solicitudes---------------------
    public static function ListarSolicitudes()
    {
        $proy = null; //array a retornar
        $cnx = BDatos::getDBConnection(); //cadena de conexion
        $query = "SELECT * FROM `Solicitudes` ORDER BY `Id_Mascota`"; //consulta a ejecutar
        $make = $cnx->prepare($query); //prepara cadena de la consulta
        $make->execute(); //ejecutamos el select de la consulta

        $proy = $make->fetchAll(PDO::FETCH_ASSOC); //recibir coleccion de datos

        return $proy;
    }

    //--------------------Eliminar Solicitud---------------------------
    public static function EliminarSolicitud($id)
    {
        //data -> sera un array con los datos a insertar
        $resp = 'false';
        //llamar conexion
        $cnx = BDatos::getDBConnection();
        //definir consulta
        $query = "DELETE FROM `Solicitudes` WHERE Id_Solicitud = :id";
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

    //--------------------------Listar Historial de Adopciones---------------------
    public static function ListarHistorialAdopciones()
    {
        $proy = null; //array a retornar
        $cnx = BDatos::getDBConnection(); //cadena de conexion
        $query = "SELECT HA.Id_Historial_Adopcion, HA.Id_Mascota, M.Nombre, HA.Nombre_Adoptante,
                HA.Telefono_Adoptante, HA.Direccion_Adoptante, HA.Fecha_Adopcion
                FROM Historial_Adopcion HA 
                INNER JOIN Mascotas M ON HA.Id_Mascota = M.Id_Mascota  
                ORDER BY `Id_Historial_Adopcion`"; //consulta a ejecutar
        $make = $cnx->prepare($query); //prepara cadena de la consulta
        $make->execute(); //ejecutamos el select de la consulta

        $proy = $make->fetchAll(PDO::FETCH_ASSOC); //recibir coleccion de datos

        return $proy;
    }

    //--------------------Eliminar Historial---------------------------
    public static function EliminarHistorialAdopcion($id)
    {
        //data -> sera un array con los datos a insertar
        $resp = 'false';
        //llamar conexion
        $cnx = BDatos::getDBConnection();
        //definir consulta
        $query = "DELETE FROM `historial_adopcion` WHERE Id_Historial_Adopcion = :id";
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

    //--------------------Insertar Entrada a historial---------------------------
    public static function InsertarEntradaHistorial($datas)
    {
        //data -> sera un array con los datos a insertar
        $resp = 'false';
        //llamar conexion
        $cnx = BDatos::getDBConnection();
        //definir consulta
        $query = "INSERT INTO `historial_adopcion`(`Id_Mascota`, `Nombre_Adoptante`, 
            `Telefono_Adoptante`, `Direccion_Adoptante`, `Fecha_Adopcion`) 
            VALUES (:id, :nombre, :telefono, :direccion, :Fecha_Adopcion)";
        //preparar consulta
        $make = $cnx->prepare($query);
        $make->bindParam(':id', $datas['id']);
        $make->bindParam(':nombre', $datas['nombre']);
        $make->bindParam(':telefono', $datas['telefono']);
        $make->bindParam(':direccion', $datas['direccion']);
        $make->bindParam(':Fecha_Adopcion', $datas['Fecha_Adopcion']);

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

    //--------------------Verificar que ID de la mascota exista---------------------------
    public static function VerificarMascota($id)
    {
        $cnx = BDatos::getDBConnection(); //cadena de conexion
        $query = "SELECT * FROM `mascotas` WHERE Id_Mascota = :id "; //consulta a ejecutar
        $make = $cnx->prepare($query); //prepara cadena de la consulta
        $make->bindParam(':id', $id);
        $make->execute(); //ejecutamos el select de la consulta

        if ($make->rowCount() > 0) {
            return true; // El usuario para este voluntario existe
        } else {
            return false; // El usuario para este voluntario no existe
        }
    }

    //--------------------- Muestra los datos de una entrada en concreto --------------------------------
    public static function idEntradaHistorial($id)
    {
        $cnx = BDatos::getDBConnection(); // obtener la conexión a la base de datos
        $query = "SELECT * FROM historial_adopcion WHERE Id_Historial_Adopcion = :id"; // consulta 
        $make = $cnx->prepare($query); // preparar la consulta
        $make->bindParam(':id', $id, PDO::PARAM_INT); // vincular el parámetro
        $make->execute(); // ejecutar la consulta
        $proy = $make->fetch(PDO::FETCH_ASSOC); // obtener un único resultado
        return $proy;
    }

    //---------------------------------Modificar Entrada Historial-------------------------------
    public static function ActualizarEntradaHistorial($datas)
    {
        // data -> será un array con los datos a actualizar
        $resp = false;
        // llamar conexión
        $cnx = BDatos::getDBConnection();
        // definir consulta
        $query = "UPDATE historial_adopcion SET Id_Mascota = :id_mascota, Nombre_Adoptante = :nombre,
        Telefono_Adoptante = :telefono, Direccion_Adoptante = :direccion, Fecha_Adopcion = :Fecha_Adopcion
        WHERE Id_Historial_Adopcion = :id";
        // preparar consulta
        $make = $cnx->prepare($query);
        $make->bindParam(':id_mascota', $datas['id_mascota']);
        $make->bindParam(':nombre', $datas['nombre']);
        $make->bindParam(':telefono', $datas['telefono']);
        $make->bindParam(':direccion', $datas['direccion']);
        $make->bindParam(':Fecha_Adopcion', $datas['Fecha_Adopcion']);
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

        //--------------------Insertar Solicitud de adopcion---------------------------
        public static function InsertarSolicitud($datas)
        {
            //data -> sera un array con los datos a insertar
            $resp = 'false';
            //llamar conexion
            $cnx = BDatos::getDBConnection();
            //definir consulta
            $query = "INSERT INTO `solicitudes`( `Id_Mascota`, `Nombre_Adoptante`, `Telefono_Adoptante`, `Direccion_Adoptante`)
            VALUES (:id,:nombre,:telefono,:direccion)";
            //preparar consulta
            $make = $cnx->prepare($query);
            $make->bindParam(':nombre', $datas['nombre']);
            $make->bindParam(':id', $datas['id']);
            $make->bindParam(':telefono', $datas['telefono']);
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
    
}
