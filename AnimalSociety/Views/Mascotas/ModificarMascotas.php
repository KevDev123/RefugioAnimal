<?php
$title_page = 'Modificar Mascota'; //Nombre de la pestaña  
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuAdmin.php'); //llamando al archivo con el menú de la página
include('../../Models/Mascotas.php');

// Verifica si el parámetro id está en la URL
if (!isset($_GET['id'])) {
    die('Error: el ID de la mascota no está definido.');
}

//recibe el id enviado en la URL en una variable
$id = $_GET['id'];
//arreglo unico de una mascota
$mascota = Mascotas::idMascota($id);

// Comprueba si hay datos en el arreglo
if (!$mascota) {
    die('Error: no se encontró la mascota con el ID proporcionado.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'modificarMascota') {
    // Capturar datos del formulario
    $nombre = $_POST['nombre'];
    $fecha = $_POST['fecha'];
    $especie = $_POST['especie'];
    $estado = $_POST['estado'];
    $comentario = $_POST['comentario'];

    // Manejar la ruta de la foto si se sube una nueva
    $ruta_foto = $mascota['Ruta_Foto']; // usar la ruta actual por defecto
    $nuevo_archivo_subido = false;
    $fotoNueva = '';

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
        // Directorio donde se guardarán las imágenes
        $directorio = "../../Content/img/Mascotas/";
        // Ruta completa del archivo que se va a guardar
        $archivo = $directorio . basename($_FILES["foto"]["name"]);
        // Extensión del archivo
        $extension = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));

        // Verificar si el archivo es una imagen
        $check = getimagesize($_FILES["foto"]["tmp_name"]);
        if ($check === false) {
            echo "El archivo no es una imagen.<br/>";
        } else {
            // Comprobar si el archivo ya existe
            if (file_exists($archivo)) {
                // Eliminar el archivo existente antes de mover el nuevo archivo
                unlink($archivo);
            }

            // Comprobar el tamaño del archivo (500KB como ejemplo)
            if ($_FILES["foto"]["size"] > 500000) {
                echo "Lo siento, tu archivo es demasiado grande.<br/>";
            } else {
                // Permitir ciertos formatos de archivo
                $extensiones = array("jpg", "jpeg", "png", "gif");
                if (!in_array($extension, $extensiones)) {
                    echo "Lo siento, solo se permiten archivos JPG, JPEG, PNG y GIF.<br/>";
                } else {
                    // Intentar subir el archivo
                    if (move_uploaded_file($_FILES["foto"]["tmp_name"], $archivo)) {
                        $fotoNueva = basename($_FILES["foto"]["name"]);
                        $nuevo_archivo_subido = true;
                    } else {
                        echo "Lo siento, hubo un error al subir tu archivo.<br/>";
                    }
                }
            }
        }
    }

    // Validar si se ha subido una nueva foto
    if ($fotoNueva == $ruta_foto) {
        $ruta_foto = $mascota['Ruta_Foto'];
    } else {
        $ruta_foto = $fotoNueva;
    }

    // Preparar datos para actualizar
    $datas = [
        'id' => $id,
        'nombre' => $nombre,
        'fecha' => $fecha,
        'especie' => $especie,
        'ruta' => $ruta_foto,
        'adopcion' => $estado,
        'comentario' => $comentario,
    ];

    // Actualizar datos en la base de datos
    if (Mascotas::ActualizarMascota($datas)) {
        header("location: ListadoMascotas.php");
        exit;
    } else {
        $RsUpdate = '<p>No se pudo completar la actualización</p>';
    }
}
?>



<div class="container d-flex flex-column justify-content-center align-items-center vh-100 m-0">
    <h1 class="display-4 text-center text-dark font-monospace">
        <img src="../../Content/img/Logo.png" style="width: 50px;" /> Modificar Mascota</h1>
    <div class="card w-75 mb-3 bg-dark text-white">
        <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="modificarMascota">
                <div class="row" style="padding: 50px; padding-bottom: 20px;">
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="nombre">Nombre</label><br/>
                        <input class="form-control" type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($mascota['Nombre']); ?>" required>
                    </div>
                    <div class="col-md-6 form-group" style="padding-left: 50px">   
                        <label class="control-label" for="fecha">Fecha Rescate</label><br/>
                        <input class="form-control" type="date" id="fecha" name="fecha" value="<?php echo htmlspecialchars($mascota['Fecha_Rescate']); ?>" required>
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="especie">Especie</label><br/>
                        <select class="form-control" id="especie" name="especie" required>
                            <option value="Perro" <?php echo ($mascota['Especie'] == 'Perro') ? 'selected' : ''; ?>>Perro</option>
                            <option value="Gato" <?php echo ($mascota['Especie'] == 'Gato') ? 'selected' : ''; ?>>Gato</option>
                        </select>
                    </div>
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="estado">Estado</label><br/>
                        <select class="form-control" id="estado" name="estado" required>
                            <option value="Disponible" <?php echo ($mascota['Apto_Adopcion'] == 'Disponible') ? 'selected' : ''; ?>>Disponible</option>
                            <option value="Recuperandose" <?php echo ($mascota['Apto_Adopcion'] == 'Recuperandose') ? 'selected' : ''; ?>>Recuperandose</option>
                            <option value="Adoptado" <?php echo ($mascota['Apto_Adopcion'] == 'Adoptado') ? 'selected' : ''; ?>>Adoptado</option>
                        </select>
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col form-group" style="padding-right: 20px">
                        <label class="control-label" for="foto">Foto</label><br/>
                        <input class="form-control" type="file" id="foto" name="foto">
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col form-group" style="padding-right: 20px">
                        <label class="control-label" for="comentario">Comentario</label><br/>
                        <textarea class="form-control" name="comentario"><?php echo htmlspecialchars($mascota['Comentario']); ?></textarea>
                    </div>
                </div>
                <div class="row" style="padding: 20px; padding-top: 0px;">
                    <div class="col text-center">
                        <button type="submit" name="btnModificarMascota" class="btn btn-primary btn-block btn-lg">Modificar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php    
    include('../shared/footer.php'); //llamando al archivo pie de página
?>