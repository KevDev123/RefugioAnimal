<?php
$title_page = 'Login'; //Nombre de la pestaña   
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../../Models/bd.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['user'];
    $password = $_POST['password'];

    $login = BDatos::VerificarLogin($user, $password);

    if ($login) {
        session_start();
        $_SESSION['username'] = $login['Usuario'];
        $_SESSION['Tipo_Usuario'] = $login['Tipo_Usuario'];
        $_SESSION['Nombre'] = $login['Nombre_Voluntario'] . " " . $login['Apellido_Voluntario'];
        header("Location: Administracion.php");
        exit();
    } else {
        echo "<span class='text-danger'>Usuario o contraseña incorrectos</span>";
    }
}
?>

<body class="bg-dark">
    <div class="container text-center">
        <div class="row">
            <div class="col-12 col-sm-8 col-md-6 m-auto mt-5 pt-5">
                <div class="card bg-secondary-subtle">
                    <div class="card-body">
                        <br />
                        <h4>Sistema de administración de "Animal Society"</h4>
                        <hr />
                        <form action="" method="post">
                            <div class="row">
                                <div class="input-group mb-3">
                                    <span class="input-group-text">Usuario</span>
                                    <input type="text" class="form-control" id="user" name="user" aria-describedby="basic-addon1">
                                </div>
                            </div>
                            <br />
                            <div class="row">
                                <div class="input-group mb-3">
                                    <span class="input-group-text">Contraseña</span>
                                    <input type="password" class="form-control" id="password" name="password" aria-describedby="basic-addon1">
                                </div>
                            </div>
                            <br />
                            <div class="form-group">
                                <div class="col-md-offset-2 col-md-12">
                                    <button type="submit" class="btn btn-primary">Iniciar sesión</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    include('../shared/footer.php'); //llamando al archivo pie de página
    ?>