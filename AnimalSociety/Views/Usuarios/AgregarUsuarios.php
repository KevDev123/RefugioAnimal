<?php
$title_page = 'Agregar Usuario'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuAdmin.php'); //llamando al archivo con el menú de la página
include('../../Models/Usuarios.php');
$RsInsert = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'agregarUsuario') {

    if (isset($_POST['btnAgregarUsuario'])) {
        // Capturar datos del formulario
        $usuario = $_POST['usuario'];
        $contrasena = $_POST['contrasena'];
        $id = $_POST['id'];
        $tipo = $_POST['tipo'];

        // Asignar arreglo
        $datas = [
            'usuario' => $usuario,
            'contrasena' => $contrasena,
            'id' => $id,
            'tipo' => $tipo,
        ];

        $existeVol = Usuarios::VerificarVoluntario($id);
        $existeUser = Usuarios::VerificarUsuario($id);

        if ($existeVol == true) {
            if (Usuarios::InsertarUsuarios($datas) && $existeUser == false) {
                // Redirigir una vez se realizó el insert
                header("location: ListadoUsuarios.php");
            } else {
                $RsInsert = '<p>No se pudo completar el registro o ya existe un usuario para este voluntario</p>';
            }
        }else{
            $RsInsert = '<p>El ID de este voluntario no existe en la base de datos</p>';
        }
    }
}
?>

<div class="container d-flex flex-column justify-content-center align-items-center vh-100 m-0">
    <h1 class="display-4 text-center text-dark font-monospace">
        <img src="../../Content/img/Logo.png" style="width: 50px;" /> Agregar Usuario
    </h1>
    <div class="card w-75 mb-3 bg-dark text-white">
        <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="agregarUsuario">
                <div class="row" style="padding: 50px; padding-bottom: 20px;">
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="usuario">Usuario</label><br />
                        <input class="form-control" type="text" id="usuario" name="usuario" required>
                    </div>
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="contrasena">Contraseña</label><br />
                        <input class="form-control" type="password" id="contrasena" name="contrasena" required>
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="id">ID del Voluntario</label><br />
                        <input class="form-control" type="text" id="id" name="id" required>
                    </div>
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="tipo">Tipo de Usuario</label><br />
                        <select class="form-control" id="tipo" name="tipo" required>
                            <option value="Admin">Admin</option>
                            <option value="Voluntario">Voluntario</option>
                        </select>
                    </div>
                </div>
                <div class="row" style="padding: 20px; padding-top: 0px;">
                    <div class="col text-center">
                        <button type="submit" name="btnAgregarUsuario" class="btn btn-primary btn-block btn-lg">Agregar</button>
                    </div>
                </div>
                <?php
                //verificar insercion
                if ($RsInsert != null) {
                    echo $RsInsert;
                }
                ?>
            </form>
        </div>
    </div>
</div>
<?php
include('../shared/footer.php'); //llamando al archivo pie de página
?>