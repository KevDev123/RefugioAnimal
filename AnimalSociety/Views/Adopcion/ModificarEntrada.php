<?php
$title_page = 'Modificar Entrada Adopcion'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuAdmin.php'); //llamando al archivo con el menú de la página
include('../../Models/Adopciones.php');
$RsInsert = null;

// Verifica si el parámetro id está en la URL
if (!isset($_GET['id'])) {
    die('Error: el ID de la entrada no está definido.');
}

//recibi el id enviado en la URL en una variable
$id = $_GET['id'];
//arreglo unico de una mascota
$entrada = Adopciones::idEntradaHistorial($id);

// Comprueba si hay datos en el arreglo
if (!$entrada) {
    die('Error: no se encontró la entrada con el ID proporcionado.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'modificarEntrada') {
    // Capturar datos del formulario
    $id_mascota = $_POST['id_mascota'];
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $Fecha_Adopcion = $_POST['Fecha_Adopcion'];
    $direccion = $_POST['direccion'];

    // Preparar datos para actualizar
    $datas = [
        'id' => $id,
        'id_mascota' => $id_mascota,
        'nombre' => $nombre,
        'telefono' => $telefono,
        'Fecha_Adopcion' => $Fecha_Adopcion,
        'direccion' => $direccion,
    ];

    // Actualizar datos en la base de datos
    if (Adopciones::ActualizarEntradaHistorial($datas)) {
        echo "Los datos de la entrada se actualizaron correctamente.";
        header("location: ListadoAdopciones.php");
        exit;
    } else {
        $RsUpdate = '<p>No se pudo completar la actualización</p>';
    }
}
?>

<div class="container d-flex flex-column justify-content-center align-items-center vh-100 m-0">
    <h1 class="display-4 text-center text-dark font-monospace">
        <img src="../../Content/img/Logo.png" style="width: 50px;" /> Modificar entrada en historial
    </h1>
    <div class="card w-75 mb-3 bg-dark text-white">
        <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="modificarEntrada">
                <div class="row" style="padding: 50px; padding-bottom: 20px;">
                    <div class="form-group" style="padding-left: 50px; padding-right: 20px">
                        <label class="control-label" for="id_mascota">ID mascota</label><br />
                        <input class="form-control" type="text" id="id_mascota" name="id_mascota" value="<?php echo htmlspecialchars($entrada['Id_Mascota']); ?>"  readonly>
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="nombre">Nombre Adoptante</label><br />
                        <input class="form-control" type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($entrada['Nombre_Adoptante']); ?>"  required>
                    </div>
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="telefono">Telefono Adoptante</label><br />
                        <input class="form-control" type="text" id="telefono" name="telefono" value="<?php echo htmlspecialchars($entrada['Telefono_Adoptante']); ?>"  required>
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="direccion">Direccion Adoptante</label><br />
                        <input class="form-control" type="text" id="direccion" name="direccion" value="<?php echo htmlspecialchars($entrada['Direccion_Adoptante']); ?>"  required>
                    </div>
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="Fecha_Adopcion">Fecha de Adopcion</label><br />
                        <input class="form-control" type="date" id="Fecha_Adopcion" name="Fecha_Adopcion" value="<?php echo htmlspecialchars($entrada['Fecha_Adopcion']); ?>"  required>
                    </div>
                </div>
                <div class="row" style="padding: 20px; padding-top: 0px;">
                    <div class="col text-center">
                        <button type="submit" name="btnModificarEntrada" class="btn btn-primary btn-block btn-lg">Modificar</button>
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