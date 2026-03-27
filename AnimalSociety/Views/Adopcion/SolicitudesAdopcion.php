<?php 
$title_page = 'Listado de Solicitudes'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuAdmin.php'); //llamando al archivo con el menú de la página
include('../../Models/Adopciones.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && $action == "eliminarSolicitud") {
    if (isset($_POST['id'])) {
        $id = $_POST['id'];

        try {
            // Llamar a la función que eliminará al usuario en la base de datos
            if (Adopciones::EliminarSolicitud($id)) {
                // Redireccionar a la página de la lista de usuarios después de la eliminación
                header("Location: SolicitudesAdopcion.php");
                exit();
            } else {
                echo "Error: No se pudo eliminar la solicitud.";
            }
        } catch (Exception $e) {
            echo "Error: " . htmlspecialchars($e->getMessage());
        }
    } else {
        echo "Error: ID de solicitud no proporcionado.";
    }
}
?>

<br />
<h1 class="display-4 text-center text-dark font-monospace">
    <img src="../../Content/img/Logo.png" style="width: 50px;" /> Solicitudes de Adopcion
</h1>
<br />
<div class="table-responsive-xl">
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID solicitud</th>
                <th>ID mascota</th>
                <th>Nombre adoptante</th>
                <th>Telefono adoptante</th>
                <th>Direccion adoptante</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody class="table-secondary table-group-divider">
            <?php
            try {

                $pry = Adopciones::ListarSolicitudes(); // arreglo de bd
                if ($pry != null) {
                    foreach ($pry as $data) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($data['Id_Solicitud']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Id_Mascota']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Nombre_Adoptante']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Telefono_Adoptante']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Direccion_Adoptante']) . '</td>';
                        echo '<td>
                        <div class="d-flex" style="padding: 20px; padding-top: 0px;">
                        <div class="text-center">
                            <form method="POST" action="" onsubmit="return confirm(\'¿Estás seguro de que deseas eliminar esta solicitud con ID: #' . htmlspecialchars($data['Id_Solicitud']) . '?\');">
                                <input type="hidden" name="action" value="eliminarSolicitud">
                                <input type="hidden" name="id" value="' . $data['Id_Solicitud'] . '">
                                <button type="submit" class="btn btn-danger">Eliminar</button>
                            </form>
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