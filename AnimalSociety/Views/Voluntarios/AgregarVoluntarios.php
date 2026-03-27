<?php
$title_page = 'Agregar Voluntario'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuAdmin.php'); //llamando al archivo con el menú de la página
include('../../Models/Voluntarios.php');
$RsInsert = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'agregarVoluntario') {

    if (isset($_POST['btnAgregarVoluntario'])) {
        // Capturar datos del formulario
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $dui = $_POST['dui'];
        $genero = $_POST['genero'];
        $telefono = $_POST['telefono'];
        $fecha_nacimiento = $_POST['fecha_nacimiento'];
        $direccion = $_POST['direccion'];

        // Asignar arreglo
        $datas = [
            'nombre' => $nombre,
            'apellido' => $apellido,
            'dui' => $dui,
            'genero' => $genero,
            'telefono' => $telefono,
            'fecha_nacimiento' => $fecha_nacimiento,
            'direccion' => $direccion,
        ];

        if (Voluntarios::InsertarVoluntarios($datas)) {
            // Redirigir una vez se realizó el insert
            header("location: ListadoVoluntarios.php");
        } else {
            $RsInsert = '<p>No se pudo completar el registro</p>';
        }
    }
}
?>

<div class="container d-flex flex-column justify-content-center align-items-center vh-100 m-0">
    <h1 class="display-4 text-center text-dark font-monospace">
        <img src="../../Content/img/Logo.png" style="width: 50px;" /> Agregar Voluntarios
    </h1>
    <div class="card w-75 mb-3 bg-dark text-white">
        <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="agregarVoluntario">
                <div class="row" style="padding: 50px; padding-bottom: 20px;">
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="nombre">Nombre</label><br />
                        <input class="form-control" type="text" id="nombre" name="nombre" required>
                    </div>
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="apellido">Nombre</label><br />
                        <input class="form-control" type="text" id="apellido" name="apellido" required>
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="dui">DUI</label><br />
                        <input class="form-control" type="text" id="dui" name="dui" required>
                    </div>
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="genero">Genero</label><br />
                        <select class="form-control" id="genero" name="genero" required>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="telefono">Telefono</label><br />
                        <input class="form-control" type="text" id="telefono" name="telefono" required>
                    </div>
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="fecha_nacimiento">Fecha de Nacimiento</label><br />
                        <input class="form-control" type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col form-group" style="padding-right: 20px">
                        <label class="control-label" for="direccion">Direccion</label><br />
                        <textarea class="form-control" name="direccion"></textarea>
                    </div>
                </div>
                <div class="row" style="padding: 20px; padding-top: 0px;">
                    <div class="col text-center">
                        <button type="submit" name="btnAgregarVoluntario" class="btn btn-primary btn-block btn-lg">Agregar</button>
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