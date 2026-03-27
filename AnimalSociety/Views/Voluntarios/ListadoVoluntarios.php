<?php 
$title_page = 'Listado de Voluntarios'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuAdmin.php'); //llamando al archivo con el menú de la página
include('../../Models/Voluntarios.php');
?>
<br />
<h1 class="display-4 text-center text-dark font-monospace">
    <img src="../../Content/img/Logo.png" style="width: 50px;" /> Listado de Voluntarios
</h1>
<br />
<div class="table-responsive-xl">
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>DUI</th>
                <th>Genero</th>
                <th>Telefono</th>
                <th>Fecha_Nacimiento</th>
                <th>Direccion</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody class="table-secondary table-group-divider">
            <?php
            try {

                $pry = Voluntarios::ListarVoluntarios(); // arreglo de bd
                if ($pry != null) {
                    foreach ($pry as $data) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($data['Id_Voluntario']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Nombre_Voluntario']) . ' ' . htmlspecialchars($data['Apellido_Voluntario']) .  '</td>';
                        echo '<td>' . htmlspecialchars($data['DUI']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Genero']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Telefono']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Fecha_Nacimiento']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Direccion']) . '</td>';
                        echo '<td>
                            <div class="d-flex" style="padding: 20px; padding-top: 0px;">
                                <div class="text-center p-2">
                                <a href="ModificarVoluntarios.php?id=' . $data['Id_Voluntario'] . '" class="btn btn-primary">Modificar</a>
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