<?php 
$title_page = 'Agregar Mascota'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuAdmin.php'); //llamando al archivo con el menú de la página
include('../../Models/Mascotas.php');
$RsInsert = null;
$ruta_foto = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == "agregarMascota") {
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
        // Directorio donde se guardarán las imágenes
        $directorio = "../../Content/img/Mascotas/";
        
        //construccion de directorio de la imagen
        // Generar un nombre de archivo único
        $nombre_archivo = pathinfo($_FILES["foto"]["name"], PATHINFO_FILENAME);
        $extension = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
        $nombre_unico = $nombre_archivo . "." . $extension; // Si quieres mantener el nombre original
        $archivo = $directorio . $nombre_unico;

        // Variable para controlar si la subida es correcta
        $subida = 1;
        
        // Comprobar si el archivo es una imagen real o un archivo falso
        $check = getimagesize($_FILES["foto"]["tmp_name"]);
        if ($check !== false) {
            $subida = 1;
        } else {
            echo "El archivo no es una imagen.<br/>";
            $subida = 0;
        }

        // Comprobar el tamaño del archivo (500KB como ejemplo)
        if ($_FILES["foto"]["size"] > 500000) {
            echo "Lo siento, tu archivo es demasiado grande.<br/>";
            $subida = 0;
        }

        // Permitir ciertos formatos de archivo
        $extensiones = array("jpg", "jpeg", "png", "gif");
        if (!in_array($extension, $extensiones)) {
            echo "Lo siento, solo se permiten archivos JPG, JPEG, PNG y GIF.<br/>";
            $subida = 0;
        }

        // Comprobar si $subida es 0 debido a un error
        if ($subida == 0) {
            echo "Lo siento, tu archivo no fue subido.<br/>";
        } else {
            // Si el archivo ya existe, eliminarlo por problemas de sobreescritura
            if (file_exists($archivo)) {
                unlink($archivo);
            }

            // Intentar subir el archivo
            if (move_uploaded_file($_FILES["foto"]["tmp_name"], $archivo)) {
                $ruta_foto = $nombre_unico;
            } else {
                //para depuracion xd
                echo "Lo siento, hubo un error al subir tu archivo.<br/>";
            }
        }
    } else {
        echo "No se ha subido ninguna imagen o se produjo un error al subir la imagen.<br/>";
    }
}

// Validar si hay un post del formulario para insertar antes de cargar pagina
if(isset($_POST['btnAgregarMascotas'])){
    // Capturar datos del formulario
    $nombre = $_POST['nombre'];
    $fecha = $_POST['fecha'];
    $especie = $_POST['especie'];
    $estado = $_POST['estado'];
    $comentario = $_POST['comentario'];

    // Asignar arreglo :nombre,:fecha,:especie,:ruta,:adopcion,:comentario
    $datas = [
        'nombre' => $nombre,
        'fecha' => $fecha,
        'especie' => $especie,
        'ruta' => $ruta_foto, // Ruta de la imagen
        'adopcion' => $estado,
        'comentario' => $comentario,
    ];


    if(Mascotas::InsertarMascota($datas)){
        // Redirigir una vez se realizó el insert
        header("location: ListadoMascotas.php");
    } else{
        $RsInsert = '<p>No se pudo completar el registro</p>';
    }
}
?>

<div class="container d-flex flex-column justify-content-center align-items-center vh-100 m-0">
    <h1 class="display-4 text-center text-dark font-monospace">
        <img src="../../Content/img/Logo.png" style="width: 50px;" /> MASCOTAS</h1>
    <div class="card w-75 mb-3 bg-dark text-white">
        <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="agregarMascota">
                <div class="row" style="padding: 50px; padding-bottom: 20px;">
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="nombre">Nombre</label><br/>
                        <input class="form-control" type="text" id="nombre" name="nombre" required>
                    </div>

                    <div class="col-md-6 form-group" style="padding-left: 50px">   
                        <label class="control-label" for="fecha">Fecha Rescate</label><br/>
                        <input class="form-control" type="date" id="fecha" name="fecha" required>
                    </div>
                </div>

                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col-md-6 form-group" style="padding-right: 20px">
                        <label class="control-label" for="especie">Especie</label><br/>
                        <select class="form-control" id="especie" name="especie" required>
                            <option selected>Seleccione la especie</option>
                            <option value="Perro">Perro</option>
                            <option value="Gato">Gato</option>
                        </select>
                    </div>
                    <div class="col-md-6 form-group" style="padding-left: 50px">
                        <label class="control-label" for="estado">Estado</label><br/>
                        <select class="form-control" id="estado" name="estado" required>
                            <option selected>Seleccione el estado</option>
                            <option value="Disponible">Disponible</option>
                            <option value="Recuperandose">Recuperandose</option>
                            <option value="Adoptado">Adoptado</option>
                        </select>
                    </div>          
                </div>

                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 40px;">
                    <div class="col form-group" style="padding-right: 20px">                     
                        <label class="control-label" for="foto">Foto</label><br/>
                        <input class="form-control" type="file" id="foto" name="foto">
                    </div>
                </div>
                <div class="row" style="padding: 50px; padding-top: 0px; padding-bottom: 50px;">
                    <div class="col form-group" style="padding-right: 20px">
                        <label class="control-label" for="comentario">Comentario</label><br/>
                        <textarea class="form-control" name="comentario"></textarea>  
                    </div>
                </div>
                <div class="row" style="padding: 20px; padding-top: 0px;">
                    <div class="col text-center">
                        <button type="submit" name="btnAgregarMascotas" class="btn btn-primary btn-block btn-lg">Agregar</button>
                    </div>
                </div>
                <?php
                //verificar insercion
                if($RsInsert != null){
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
