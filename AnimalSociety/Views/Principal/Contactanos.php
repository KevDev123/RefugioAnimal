<?php
$title_page = 'Contactanos'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuPrincipal.php'); //llamando al archivo con el menú de la página

echo '<style>
/* Alinea verticalmente el contenido de los contenedores */
.container-fluid .row {
    margin-top: 20px;
}

.Fondo {
    background-image: url(../../Content/img/Principal/huellas.jpg);
    background-size: cover;
    background-position: center;
    min-height: 100vh; /*el fondo abarque toda la altura de la ventana */
}

.socials a img {
    transition: transform 0.3s;
}

    .socials a img:hover {
        transform: scale(1.2);
    }

.link h3 {
    margin-top: 0.5rem;
}

footer {
    position: fixed;
    bottom: 0;
    width: 100%;
    background-color: #343a40; /* Color de fondo oscuro */
    color: #fff; /* Color del texto blanco */
    padding: 20px 0; /* Espaciado interno superior e inferior */
}
</style>';
?>
<!-- Contenido de la página de contacto -->
<div class="container-fluid mt-5">
    <div class="row justify-content-center">
        <!-- Alinea el contenido horizontalmente al centro -->
        <div class="col-md-6">
            <h1>Contáctenos</h1>
            <p>¡Estamos aquí para ayudarte! Puedes contactarnos a través del siguiente formulario o utilizando la información de contacto proporcionada.</p>
            <p>Para cualquier consulta o asistencia, no dudes en contactarnos.</p>
            <img src="../..//Content/img/Social/telephone.png" alt="Facebook" style="width: 24px;">
            <strong>Teléfono:</strong> +503 7693 7524
            <p></p>
            <img src="../..//Content/img/Social/correo.png" alt="Facebook" style="width: 24px;">
            <strong>Correo electrónico:</strong> info@refugiodeanimales.com</p>
            <p></p>
            <img src="../..//Content/img/Social/map.png" alt="Facebook" style="width: 24px;" />
            <strong>Dirección:</strong> El salvador, San Salvador, soyapango, por ahi donde no llega diosito
        </div>
    </div>
</div>
<?php
include('../shared/footerPrincipal.php'); //llamando al archivo pie de página
?>