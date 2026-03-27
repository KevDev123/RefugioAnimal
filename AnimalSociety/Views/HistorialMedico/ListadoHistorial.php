<?php 
$title_page = 'Historial Medico'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuAdmin.php'); //llamando al archivo con el menú de la página
include('../../Models/HistorialMedico.php');

//recibe los datos enviado en la URL en una variable
$idMascota = $_GET['idMascota'];
$nombre = $_GET['nombre'];
?>

<br />
<h1 class="display-4 text-center text-dark font-monospace">
    <img src="../../Content/img/Logo.png" style="width: 50px;" /> Historial Medico de <?php echo $nombre ?> 
</h1>
<br />
<div>
    <?php
        echo '<a href="AgregarEntradaHistorial.php?idMascota=' . $idMascota . '&&nombre='. $nombre . '" class="btn btn-success">Agregar nueva entrada</a>'
    ?>
</div>
<br />
<div class="table-responsive-xl">
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>ID Voluntario</th>
                <th>Nombre Voluntario</th>
                <th>Tipo Consulta</th>
                <th>Fecha Consulta</th>
                <th class="col-md-2">Descripcion</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody class="table-secondary table-group-divider">
            <?php
            try {

                $pry = HistorialMedico::ListarHistorialMedico($idMascota); // arreglo de bd
                if ($pry != null) {
                    foreach ($pry as $data) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($data['Id_Historial']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Id_Voluntario']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Nombre_Voluntario']) . ' ' . htmlspecialchars($data['Apellido_Voluntario']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Tipo_Consulta']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Fecha_Consulta']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Descripcion']) . '</td>';
                        echo '<td>
                            <div class="d-flex" style="padding: 20px; padding-top: 0px;">
                                <div class="text-center p-2">
                                    <a href="ModificarEntradaHistorial.php?idEnt=' . $data['Id_Historial'] . "&&idMascota=" . $idMascota . '&&nombre=' . $nombre . '" class="btn btn-primary">Modificar</a>
                                </div>
                            </div>  
                        </td>';                      
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="8">No se encontraron datos</td></tr>';
                }
            } catch (Exception $e) {
                echo '<tr>';
                echo '<td colspan="8">No se encontraron datos: ' . htmlspecialchars($e->getMessage()) . '</td>';
                echo '</tr>';
            }
        
            ?>     
        </tbody>
    </table>
</div>
<?php    
    include('../shared/footer.php'); //llamando al archivo pie de página
?>