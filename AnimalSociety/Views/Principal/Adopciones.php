<?php
$title_page = 'Adopciones'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuPrincipal.php'); //llamando al archivo con el menú de la página
include('../../Models/Mascotas.php');

echo '<style>
    .card-img-top {
        height: 200px; 
        object-fit: cover; 
    }
    .Fondo {
        background-image: url(../../Content/img/Principal/huellas.jpg);
    }    
    </style>'
?>
<div class="container mt-5">
    <div class="card">
        <div class="card-body">
            <h1>Lista de peluditos en adopción</h1>
            <p>
                Estos son nuestros ángeles que buscan poder encontrar su hogar para siempre.
            </p>
        </div>
    </div>
    <div class="card">
        <div class="card-header text-center">
            <h1>Adoptame 😺!</h1>
        </div>
        <div class="card-body">
            <div class="row">
                <?php
                try {
                    $mascota = Mascotas::ListarMascotas();
                    if ($mascota != null) {
                        foreach ($mascota as $data) {
                            $rutaFoto = '../../Content/img/Mascotas/' . htmlspecialchars($data['Ruta_Foto']);
                            echo ' <!-- Mascota 1 -->
                                    <div class="col-md-4 mb-4">
                                        <div class="card">';
                            echo '<img src="' . $rutaFoto . '" class="card-img-top" alt="Mascota 1">';

                            echo ' <div class="card-body text-center">
                                    <h5 class="card-title">' . $data['Nombre'] . '</h5>
                                        <a href="MascotaAdoptada.php?id=' . $data['Id_Mascota'] . '&solicitud=' . ($solicitud = false) . '" class="btn btn-primary">Ver Más...</a>';
                            echo '            </div>
                                        </div>
                                    </div>';
                        }
                    } else {
                        echo '<h3>No se encontraron datos</h3>';
                    }
                } catch (Exception $e) {
                }
                ?>
            </div>
        </div>
    </div>
</div>
<?php
include('../shared/footerPrincipal.php'); //llamando al archivo pie de página
?>