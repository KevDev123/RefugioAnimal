<?php
$title_page = 'Modificar Historial'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuAdmin.php'); //llamando al archivo con el menú de la página
include('../../Models/HistorialMedico.php');
$RsInsert = null;

$idMascota = $_GET['idMascota'];
$nombre = $_GET['nombre'];

// Verifica si el parámetro id está en la URL
if (!isset($_GET['idEnt'])) {
    die('Error: el ID de la entrada no está definido.');
}

//recibi el id enviado en la URL en una variable
$id = $_GET['idEnt'];
//arreglo unico de un voluntario
$historial = HistorialMedico::idEntrada($id);

// Comprueba si hay datos en el arreglo
if (!$historial) {
    die('Error: no se encontró la entrada con el ID proporcionado.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'modificarHistorial') {
    // Capturar datos del formulario
    $idVol = $_POST['idVol'];
    $idMasc = $_POST['idMasc'];
    $fecha = $_POST['fecha'];
    $tipo = $_POST['tipo'];
    $descripcion = $_POST['descripcion'];
    $url = 'ListadoHistorial.php?idMascota=' . urlencode($idMascota) . '&&nombre=' . urlencode($nombre);

    // Preparar datos para actualizar
    $datas = [
        'idHist' => $id,
        'idVol' => $idVol,
        'idMasc' => $idMasc,
        'fecha' => $fecha,
        'tipo' => $tipo,
        'descripcion' => $descripcion,
    ];
    // Actualizar datos en la base de datos
    if (HistorialMedico::ActualizarEntradaHistorial($datas)) {
        echo "Los datos de la entrada se actualizaron correctamente.";
        header("location: $url");
        exit;
    } else {
        $RsUpdate = '<p>No se pudo completar la actualización</p>';
    }
}
?>

<div class="container d-flex flex-column justify-content-center align-items-center vh-100 m-0">
    <h1 class="display-4 text-center text-dark font-monospace">
        <img src="../../Content/img/Logo.png" style="width: 50px;" /> Modificar Entrada en Historial Medico
    </h1>
    <div class="card w-75 mb-3 bg-dark text-white">
        <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="modificarHistorial">
                <div class="row" style="padding: 50px; padding-bottom: 20px;">
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="idVol">ID voluntario</label><br />
                        <input class="form-control" type="text" id="idVol" name="idVol" value="<?php echo htmlspecialchars($historial['Id_Voluntario']); ?>" required>
                    </div>
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="idMasc">ID mascota</label><br />
                        <input class="form-control" type="text" id="idMasc" name="idMasc" value="<?php echo htmlspecialchars($idMascota); ?>" readonly>
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="fecha">Fecha de la consulta</label><br />
                        <input class="form-control" type="date" id="fecha" name="fecha" value="<?php echo htmlspecialchars($historial['Fecha_Consulta']); ?>" required>
                    </div>
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="tipo">Tipo de Consulta</label><br />
                        <select class="form-control" id="tipo" name="tipo" required>
                            <option value="Vacunacion" <?php echo ($historial['Tipo_Consulta'] == 'Vacunacion') ? 'selected' : ''; ?>>Vacunacion</option>
                            <option value="Consulta" <?php echo ($historial['Tipo_Consulta'] == 'Consulta') ? 'selected' : ''; ?>>Consulta</option>
                            <option value="Cirugia" <?php echo ($historial['Tipo_Consulta'] == 'Cirugia') ? 'selected' : ''; ?>>Cirugia</option>
                            <option value="Examenes" <?php echo ($historial['Tipo_Consulta'] == 'Examenes') ? 'selected' : ''; ?>>Examenes</option>
                        </select>
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 50px;">
                    <div class="col form-group" style="padding-right: 20px">
                        <label class="control-label" for="descripcion">Descripcion</label><br />
                        <textarea class="form-control" name="descripcion"><?php echo ($historial['Descripcion']); ?></textarea>
                    </div>
                </div>
                <div class="row" style="padding: 20px; padding-top: 0px;">
                    <div class="col text-center">
                        <button type="submit" name="btnModificarHistorial" class="btn btn-primary btn-block btn-lg">Agregar</button>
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