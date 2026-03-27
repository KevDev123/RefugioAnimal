<?php
$title_page = 'Listado de usuarios'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuAdmin.php'); //llamando al archivo con el menú de la página
include('../../Models/Usuarios.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && $action == "eliminarUsuario") {
    if (isset($_POST['id'])) {
        $id = $_POST['id'];

        try {
            // Llamar a la función que eliminará al usuario en la base de datos
            if (Usuarios::EliminarUsuario($id)) {
                // Redireccionar a la página de la lista de usuarios después de la eliminación
                header("Location: ListadoUsuarios.php");
                exit();
            } else {
                echo "Error: No se pudo eliminar el usuario.";
            }
        } catch (Exception $e) {
            echo "Error: " . htmlspecialchars($e->getMessage());
        }
    } else {
        echo "Error: ID de usuario no proporcionado.";
    }
}
?>
<br />
<h1 class="display-4 text-center text-dark font-monospace">
    <img src="../../Content/img/Logo.png" style="width: 50px;" /> Listado de Usuarios
</h1>
<br />
<div class="table-responsive-xl">
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Usuario</th>
                <th>Contraseña</th>
                <th>Tipo de usuario</th>
                <th>ID voluntario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody class="table-secondary table-group-divider">
            <?php
            try {

                $pry = Usuarios::ListarUsuarios(); // arreglo de bd
                if ($pry != null) {
                    foreach ($pry as $data) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($data['Usuario']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Contrasena']) .  '</td>';
                        echo '<td>' . htmlspecialchars($data['Tipo_Usuario']) . '</td>';
                        echo '<td>' . htmlspecialchars($data['Id_Voluntario']) . '</td>';
                        echo '<td>
                                <div class="d-flex" style="padding: 20px; padding-top: 0px;">
                                    <div class="text-center">
                                        <form method="POST" action="" onsubmit="return confirm(\'¿Estás seguro de que deseas eliminar el usuario de este voluntario: #' . htmlspecialchars($data['Id_Voluntario']) . '?\');">
                                            <input type="hidden" name="action" value="eliminarUsuario">
                                            <input type="hidden" name="id" value="' . $data['Id_Voluntario'] . '">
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