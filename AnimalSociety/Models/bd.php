<?php
class BDatos
{
    //constantes de la bd
    //host BD
    private static $server = "127.0.0.1"; //"localhost"
    //Nombre BD
    private static $bdName = "animalsociety";
    //usuario BD
    private static $userBD = "root";
    //clave de usuario bd
    private static $passwBD = "";

    // ============conexion =============
    private static function connectDB()
    {
        //cadena conexion
        $cadena = 'mysql:host=' . self::$server . ";dbname=" . self::$bdName;

        //objeto de conexion con instancia a PDO
        $conexion = new PDO($cadena, self::$userBD, self::$passwBD);

        return $conexion;
    }

    public static function getDBConnection()
    {
        return self::connectDB();
    }
    
    //--------------------LOGIN PARA ADMINISTRACIÓN---------------------------
    public static function VerificarLogin($user, $pass)
    {
        $login = [];
        $cnx = BDatos::connectDB();
        $query = "select u.Usuario, u.Contrasena, u.Tipo_Usuario, v.Nombre_Voluntario, v.Apellido_Voluntario 
            from `usuarios` u inner join `voluntarios` v ON u.Id_Voluntario = v.Id_Voluntario 
            where `Usuario`= :user AND `Contrasena`= :pass";
        $make = $cnx->prepare($query);
        $make->bindParam(":user", $user);
        $make->bindParam(":pass", $pass);
        $make->execute();
        $login = $make->fetch(PDO::FETCH_ASSOC);
        return $login;
    }
}
?>