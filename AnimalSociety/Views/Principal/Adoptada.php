<?php
$title_page = 'Adopciones'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../../Models/Adopciones.php');

$id_mascota = $_GET['id']; // Obtener el ID de la mascota de la URL

if (isset($_POST['btnAdopcion'])) {
    // Capturar datos del formulario
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $solicitud = true;
    // Asignar arreglo :nombre,:fecha,:especie,:ruta,:adopcion,:comentario
    $datas = [
        'nombre' => $nombre,
        'id' => $id_mascota,
        'telefono' => $telefono,
        'direccion' => $direccion,
    ];


    if (Adopciones::InsertarSolicitud($datas)) {
        // Redirigir una vez se realizó el insert
        header("Location: MascotaAdoptada.php?id=" . $id_mascota . "&solicitud=" . ($solicitud = true));
        exit();
    } else {
        $RsInsert = '<p>No se pudo completar el registro</p>';
    }
}
?>

<style>
    body {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .adoption-container {
        width: 300px;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        background-color: #f8f9fa;
    }
</style>
</head>

<body>

    <?php
    echo '<div class="adoption-container">';
    echo '<h2 class="text-center">Formulario de Adopción</h2>';
    ?>
    <form action="" method="POST">
        <div class="form-group">
            <label for="nombre">Nombre:</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>
        <div class="form-group">
            <label for="telefono">Teléfono:</label>
            <input type="text" class="form-control" id="telefono" name="telefono" required>
        </div>
        <div class="form-group">
            <label for="direccion">Dirección:</label>
            <input type="text" class="form-control" id="direccion" name="direccion" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block" name="btnAdopcion">Adoptar</button>
    </form>
    </div>

    <?php
    include('../shared/footer.php'); //llamando al archivo pie de página
    ?>