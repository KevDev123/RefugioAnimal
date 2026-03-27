<?php
$title_page = 'Agregar Entrada Adopcion'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuAdmin.php'); //llamando al archivo con el menú de la página
include('../../Models/Adopciones.php');
$RsInsert = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'agregarEntrada') {

    if (isset($_POST['btnAgregarEntrada'])) {
        // Capturar datos del formulario
        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $telefono = $_POST['telefono'];
        $Fecha_Adopcion = $_POST['Fecha_Adopcion'];
        $direccion = $_POST['direccion'];

        // Asignar arreglo
        $datas = [
            'id' => $id,
            'nombre' => $nombre,
            'telefono' => $telefono,
            'Fecha_Adopcion' => $Fecha_Adopcion,
            'direccion' => $direccion,
        ];

        $existeMascota = Adopciones::VerificarMascota($id);

        if ($existeMascota == true) {
            if (Adopciones::InsertarEntradaHistorial($datas)) {
                // Redirigir una vez se realizó el insert
                header("location: ListadoAdopciones.php");
            } else {
                $RsInsert = '<p>No se pudo completar el registro</p>';
            }
        } else {
            $RsInsert = '<p>El ID de esta mascota no existe en la base de datos</p>';
        }
    }
}
?>

<div class="container d-flex flex-column justify-content-center align-items-center vh-100 m-0">
    <h1 class="display-4 text-center text-dark font-monospace">
        <img src="../../Content/img/Logo.png" style="width: 50px;" /> Agregar entrada en historial
    </h1>
    <div class="card w-75 mb-3 bg-dark text-white">
        <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="agregarEntrada">
                <div class="row" style="padding: 50px; padding-bottom: 20px;">
                    <div class="form-group" style="padding-left: 50px; padding-right: 20px">
                        <label class="control-label" for="id">ID mascota</label><br />
                        <input class="form-control" type="text" id="id" name="id" required>
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="nombre">Nombre Adoptante</label><br />
                        <input class="form-control" type="text" id="nombre" name="nombre" required>
                    </div>
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="telefono">Telefono Adoptante</label><br />
                        <input class="form-control" type="text" id="telefono" name="telefono" required>
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="direccion">Direccion Adoptante</label><br />
                        <input class="form-control" type="text" id="direccion" name="direccion" required>
                    </div>
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="Fecha_Adopcion">Fecha de Adopcion</label><br />
                        <input class="form-control" type="date" id="Fecha_Adopcion" name="Fecha_Adopcion" required>
                    </div>
                </div>
                <div class="row" style="padding: 20px; padding-top: 0px;">
                    <div class="col text-center">
                        <button type="submit" name="btnAgregarEntrada" class="btn btn-primary btn-block btn-lg">Agregar</button>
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