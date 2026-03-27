<?php
$title_page = 'Listado de Adopciones'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuAdmin.php'); //llamando al archivo con el menú de la página
include('../../Models/Adopciones.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && $action == "eliminarHistorial") {
    if (isset($_POST['id'])) {
        $id = $_POST['id'];

        try {
            // Llamar a la función que eliminará al usuario en la base de datos
            if (Adopciones::EliminarHistorialAdopcion($id)) {
                // Redireccionar a la página de la lista de usuarios después de la eliminación
                header("Location: ListadoAdopciones.php");
                exit();
            } else {
                echo "Error: No se pudo eliminar la entrada.";
            }
        } catch (Exception $e) {
            echo "Error: " . htmlspecialchars($e->getMessage());
        }
    } else {
        echo "Error: ID de entrada no proporcionado.";
    }
}
?>
<br />
<h1 class="display-4 text-center text-dark font-monospace">
    <img src="../../Content/img/Logo.png" style="width: 50px;" /> Listado de Adopciones
</h1>
<br />
<div>
    <a href="AgregarEntrada.php" class="btn btn-success">Agregar nueva entrada</a>
</div>
<br />
<div class="table-responsive-xl">
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID entrada</th>
                <th>ID mascota</th>
                <th>Nombre mascota</th>
                <th>Nombre Adoptante</th>
                <th>Telefono</th>
                <th>Direccion</th>
                <th>Fecha adopcion</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody class="table-secondary table-group-divider">
            <?php
            try {
                $pry = Adopciones::ListarHistorialAdopciones(); // arreglo de bd
                if ($pry != null) {
                    foreach ($pry as $data) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($data['Id_Historial_Adopcion']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Id_Mascota']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Nombre']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Nombre_Adoptante']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Telefono_Adoptante']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Direccion_Adoptante']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Fecha_Adopcion']) . '</td>';
                        echo '<td>
                            <div class="d-flex" style="padding: 20px; padding-top: 0px;">
                                <div class="text-center p-2">
                                    <a href="ModificarEntrada.php?id=' . $data['Id_Historial_Adopcion'] . '" class="btn btn-primary">Modificar</a>                                    
                                </div>
                                <div class="text-center p-2">
                                    <form method="POST" action="" onsubmit="return confirm(\'¿Estás seguro de que deseas eliminar la entrada con ID: #' . htmlspecialchars($data['Id_Historial_Adopcion']) . '?\');">
                                        <input type="hidden" name="action" value="eliminarHistorial">
                                        <input type="hidden" name="id" value="' . $data['Id_Historial_Adopcion'] . '">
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