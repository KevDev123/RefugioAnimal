<?php
$title_page = 'Modificar Voluntario'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuAdmin.php'); //llamando al archivo con el menú de la página
include('../../Models/Voluntarios.php');

// Verifica si el parámetro id está en la URL
if (!isset($_GET['id'])) {
    die('Error: el ID del voluntario no está definido.');
}

//recibi el id enviado en la URL en una variable
$id = $_GET['id'];
//arreglo unico de un voluntario
$voluntario = Voluntarios::idVoluntario($id);

// Comprueba si hay datos en el arreglo
if (!$voluntario) {
    die('Error: no se encontró el voluntario con el ID proporcionado.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'modificarVoluntario') {
    // Capturar datos del formulario
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $dui = $_POST['dui'];
    $genero = $_POST['genero'];
    $telefono = $_POST['telefono'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $direccion = $_POST['direccion'];

    // Preparar datos para actualizar
    $datas = [
        'id' => $id,
        'nombre' => $nombre,
        'apellido' => $apellido,
        'dui' => $dui,
        'genero' => $genero,
        'telefono' => $telefono,
        'fecha_nacimiento' => $fecha_nacimiento,
        'direccion' => $direccion,
    ];

    // Actualizar datos en la base de datos
    if (Voluntarios::ActualizarVoluntarios($datas)) {
        header("location: ListadoVoluntarios.php");
        exit;
    } else {
        $RsUpdate = '<p>No se pudo completar la actualización</p>';
    }
}
?>

<div class="container d-flex flex-column justify-content-center align-items-center vh-100 m-0">
    <h1 class="display-4 text-center text-dark font-monospace">
        <img src="../../Content/img/Logo.png" style="width: 50px;" /> Modificar Voluntarios
    </h1>
    <div class="card w-75 mb-3 bg-dark text-white">
        <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="modificarVoluntario">
                <div class="row" style="padding: 50px; padding-bottom: 20px;">
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="nombre">Nombre</label><br />
                        <input class="form-control" type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($voluntario['Nombre_Voluntario']); ?>" required>
                    </div>
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="nombre">Nombre</label><br />
                        <input class="form-control" type="text" id="apellido" name="apellido" value="<?php echo htmlspecialchars($voluntario['Apellido_Voluntario']); ?>" required>
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="dui">DUI</label><br />
                        <input class="form-control" type="text" id="dui" name="dui" value="<?php echo htmlspecialchars($voluntario['DUI']); ?>" required>
                    </div>
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="genero">Genero</label><br />
                        <select class="form-control" id="genero" name="genero" required>
                            <option value="Masculino" <?php echo ($voluntario['Genero'] == 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
                            <option value="Femenino" <?php echo ($voluntario['Genero'] == 'Femenino') ? 'selected' : ''; ?>>Femenino</option>
                            <option value="Otro" <?php echo ($voluntario['Genero'] == 'Otro') ? 'selected' : ''; ?>>Otro</option>
                        </select>
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="telefono">Telefono</label><br />
                        <input class="form-control" type="text" id="telefono" name="telefono" value="<?php echo htmlspecialchars($voluntario['Telefono']); ?>" required>
                    </div>
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="fecha_nacimiento">Fecha de Nacimiento</label><br />
                        <input class="form-control" type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo htmlspecialchars($voluntario['Fecha_Nacimiento']); ?>" required>
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col form-group" style="padding-right: 20px">
                        <label class="control-label" for="direccion">Direccion</label><br />
                        <textarea class="form-control" name="direccion"><?php echo htmlspecialchars($voluntario['Direccion']); ?></textarea>
                    </div>
                </div>
                <div class="row" style="padding: 20px; padding-top: 0px;">
                    <div class="col text-center">
                        <button type="submit" name="btnModificarVoluntario" class="btn btn-primary btn-block btn-lg">Modificar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
include('../shared/footer.php'); //llamando al archivo pie de página
?>