<?php 
$title_page = 'Listado de Mascotas'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuAdmin.php'); //llamando al archivo con el menú de la página
include('../../Models/Mascotas.php');
?>
<br />
<h1 class="display-4 text-center text-dark font-monospace">
    <img src="../../Content/img/Logo.png" style="width: 50px;" /> Listado de Mascotas
</h1>
<br />
<div class="table-responsive-xl">
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Fecha Rescate</th>
                <th>Especie</th>
                <th class="col-md-2">Foto</th>
                <th>Estado</th>
                <th class="col-md-2">Comentario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody class="table-secondary table-group-divider">
            <?php
            try {

                $pry = Mascotas::ListarMascotas(); // arreglo de bd
                if ($pry != null) {
                    foreach ($pry as $data) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($data['Id_Mascota']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Nombre']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Fecha_Rescate']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Especie']) . '</td>';
                        $rutaFoto = '../../Content/img/Mascotas/' . htmlspecialchars($data['Ruta_Foto']);
                        echo '<td><img src="' . $rutaFoto . '" alt="Foto mascota" style="max-width: 150px; max-height: 150px;" /></td>';
                        echo '<td>' . htmlspecialchars($data['Apto_Adopcion']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Comentario']) . '</td>';
                        echo '<td>
                            <div class="d-flex" style="padding: 20px; padding-top: 0px;">
                                <div class="text-center p-2">
                                    <a href="ModificarMascotas.php?id=' . $data['Id_Mascota'] . '" class="btn btn-primary">Modificar</a>
                                </div>
                                <div class="text-center p-2">
                                    <a href="../HistorialMedico/ListadoHistorial.php?idMascota=' . $data['Id_Mascota'] . '&&nombre='. $data['Nombre'] . '" class="btn btn-success">Historial Médico</a>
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