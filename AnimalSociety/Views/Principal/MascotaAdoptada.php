<?php
$title_page = 'Adopciones'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuPrincipal.php'); //llamando al archivo con el menú de la página
include('../../Models/Mascotas.php');

?>
<style>
    .card-body {
        background-color: #f8f9fa;
        /* Color de fondo claro */
        object-fit: cover;
    }

    .card-body h4 {
        font-size: 1.1rem;
        /* Tamaño de la fuente */
        color: black;
    }

    .card-body h4 span {
        color: white;
    }

    .adopt-button {
        margin-top: 15px;
        /* Margen superior para el botón */
    }

    .Fondo {
        background-image: url(../../Content/img/Principal/huellas.jpg);
    }
</style>
<div class="container mt-5">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <?php
                // Verifica si el parámetro id está en la URL
                if (!isset($_GET['id'])) {
                    die('Error: el ID de la mascota no está definido.');
                }

                //recibe el id enviado en la URL en una variable
                $id = $_GET['id'];

                //arreglo único de una mascota
                $mascota = Mascotas::idMascota($id);

                // Comprueba si hay datos en el arreglo
                if (!$mascota) {
                    die('Error: no se encontró la mascota con el ID proporcionado.');
                }

                try {
                    if ($mascota != null) {
                        $rutaFoto = '../../Content/img/Mascotas/' . htmlspecialchars($mascota['Ruta_Foto']);
                        echo '
                            <div class="row">
                                <div class="col">
                                    <img src="' . $rutaFoto . '" class="card-img-top" alt="Mascota 1">
                                </div>
                                <div class="col">
                                    <div class="card">
                                        <div class="card-body bg-secondary text-white">
                                            <h4>Nombre: <span>' . $mascota['Nombre'] . '</span></h4>
                                            <h4>Especie: <span>' . $mascota['Especie'] . '</span></h4>
                                            <h4>Fecha Rescate: <span>' . $mascota['Fecha_Rescate'] . '</span></h4>
                                            <h4>Comentario: <span>' . $mascota['Comentario'] . '</span></h4>
                                        </div>
                                    </div>';

                        // Comprobar si la solicitud ha sido enviada
                        $solicitudEnviada = $_GET['solicitud'];

                        if ($solicitudEnviada == true) {
                            // Si la solicitud ha sido enviada, mostrar un div con el mensaje y el botón de redirección
                            echo '
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="alert alert-success" role="alert">
                                                    Solicitud enviada, manténgase al pendiente de su teléfono porque le estaremos contactando
                                                </div>
                                                <a href="Adopciones.php" class="btn btn-primary">Mascotas</a>
                                            </div>
                                        </div>';
                        } else {
                            // Si la solicitud no ha sido enviada, mostrar el mensaje de adopción normal y el botón de adopción
                            echo '
                                        <div class="card">
                                            <div class="card-body">
                                                <h1 class="card-title">¡Hola!</h1>
                                                <p class="card-text">
                                                    Si has tomado la decisión de adoptarme, visita el siguiente enlace donde encontrarás el proceso de adopción y el formulario para postularte.
                                                </p>
                                                <a href="Adoptada.php?id=' . $id . '" class="btn btn-primary adopt-button">Adoptar</a>
                                            </div>
                                        </div>';
                        }

                        echo '</div>
                                    </div>';
                    } else {
                        echo '<h3>No se encontraron datos</h3>';
                    }
                } catch (Exception $e) {
                    // Manejo de excepciones
                }
                ?>

            </div>
        </div>
    </div>
</div>

<?php
include('../shared/footerPrincipal.php'); //llamando al archivo pie de página
?>