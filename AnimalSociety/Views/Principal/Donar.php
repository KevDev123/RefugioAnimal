<?php
$title_page = 'Donar'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuPrincipal.php'); //llamando al archivo con el menú de la página

echo '<style>
/* Estilo del fondo */
.Fondo {
    background-image: url(../../Content/img/Principal/huellas.jpg);
    background-size: cover; /* Ajusta la imagen de fondo para cubrir todo el contenedor */
    background-position: center; /* Centra la imagen de fondo */
    min-height: 100vh;
}

/* Estilo del texto y contenido */
.container-fluid .row {
    margin-top: 20px;
}

/* Estilo de los botones de donación */
.btn-donar {
    background-color: #28a745; 
    color: #fff;
    border-color: #28a745; 
}

    .btn-donar:hover {
        background-color: #218838; 
        border-color: #1e7e34; 
    }

/* Estilo del pie de página */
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

<div class="container-fluid mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1>¡Ayúdanos a hacer la diferencia!</h1>
            <p>Tu donación puede marcar la diferencia en la vida de los animales necesitados.</p>
            <p>Para donar, elige uno de los siguientes métodos:</p>
            <div class="row">
                <div class="col-md-6">
                    <h3>Transferencia Bancaria</h3>
                    <p>Puedes realizar una transferencia bancaria a nuestra cuenta bancaria:</p>
                    <p>Nombre del Banco: Banco Agricola</p>
                    <p>Número de Cuenta: 1234567890</p>
                    <p>Beneficiario: Refugio Animal Society</p>
                </div>
                <div class="col-md-6">
                    <h3>PayPal</h3>
                    <p>También puedes donar a través de PayPal:</p>
                    <p>Correo Electrónico: [Correo Electrónico de PayPal]</p>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="https://www.pcbac.com/PotalaCorporativa/login.do?" class="btn btn-lg btn-donar">¡Donar Ahora!</a>
            </div>
        </div>
    </div>
</div>

<?php
include('../shared/footerPrincipal.php'); //llamando al archivo pie de página
?>