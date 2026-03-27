<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: Login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $action = $_POST['action'];
}else {
    $action = "";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $action == 'logout') {
    session_start();
    session_unset();
    session_destroy();
    header("Location: ../Admin/Login.php");
    exit();
}
?>

<div class="row">
    <div class="col-md-3 bg-dark" style="height: 100dvh">
        <div class="collapse navbar-collapse navbar-expand-md d-flex flex-md-column">
            <br />
            <h2 class="text-white">Bienvenido/a</h2>
            <h2 class="text-white"> <?php echo $_SESSION['Nombre'] ?> </h2>
            <br />
            <div class="navbar-nav w-100 d-flex flex-md-column">
                <div class="list-group list-group-flush">
                    <?php
                        if ($_SESSION['Tipo_Usuario'] == 'Admin'){
                            echo '<a href="../Voluntarios/AgregarVoluntarios.php" class="list-group-item list-group-item-action bg-dark text-white">
                            <i class="icofont-duotone icofont-apply"></i>
                            Agregar voluntario
                            </a>
                            <br />
                            <a href="../Voluntarios/ListadoVoluntarios.php" class="list-group-item bg-dark text-white">
                                <i class="icofont-duotone icofont-users"></i>
                                Ver listado de voluntarios
                            </a>
                            <br />
                            <a href="../Usuarios/AgregarUsuarios.php" class="list-group-item bg-dark text-white">
                                <i class="icofont-duotone icofont-add-users"></i>
                                Agregar usuario
                            </a>
                            <br />
                            <a href="../Usuarios/ListadoUsuarios.php" class="list-group-item bg-dark text-white">
                                <i class="icofont-duotone icofont-address"></i>
                                Ver listado de usuarios
                            </a>
                            <br />';
                        }
                    ?>
                    <a href="../Mascotas/AgregarMascota.php" class="list-group-item bg-dark text-white">
                        <i class="icofont-duotone icofont-file-add"></i>
                        Agregar mascota
                    </a>
                    <br />
                    <a href="../Mascotas/ListadoMascotas.php" class="list-group-item bg-dark text-white">
                        <i class="icofont-duotone icofont-list"></i>
                        Ver listado de mascotas
                    </a>
                    <br />
                    <a href="../Adopcion/SolicitudesAdopcion.php" class="list-group-item bg-dark text-white">
                        <i class="icofont-duotone icofont-envelope"></i>
                        Ver solicitudes de adopción
                    </a>
                    <br />
                    <a href="../Adopcion/ListadoAdopciones.php" class="list-group-item bg-dark text-white">
                        <i class="icofont-duotone icofont-archive"></i>
                        Ver historial de adopciones
                    </a>
                    <br />
                    <div class="container d-flex justify-content-center mt-4">
                        <form action="" method="post">
                            <input type="hidden" name="action" value="logout">
                            <button type="submit" class="btn btn-danger">Cerrar sesión</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white col-md-9">