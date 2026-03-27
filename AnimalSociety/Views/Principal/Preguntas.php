<?php
$title_page = 'Contactanos'; //Nombre de la pestaña    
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

/* Estilo de las preguntas y respuestas */
.pregunta {
    font-weight: bold;
    margin-bottom: 10px;
}

.respuesta {
    margin-bottom: 20px;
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

.contenido {
    margin-bottom: 150px; /* Ajusta el margen inferior para dejar espacio para el footer */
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
</style>';
?>
<div class="container-fluid contenido">
    <h1 class="text-center">Preguntas Frecuentes</h1>

    <div class="accordion accordion-flush mt-3" id="accordionFlushExample">
        <!-- Pregunta 1 -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pregunta1" aria-expanded="false" aria-controls="pregunta1">
                    ¿Cuál es el proceso de adopción?
                </button>
            </h2>
            <div id="pregunta1" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body">
                    El proceso de adopción implica varios pasos, incluyendo la solicitud de adopción, una entrevista con el equipo de adopciones, una visita al hogar y la firma de un contrato de adopción. Para obtener más información, puedes visitar nuestra página de adopciones o ponerte en contacto con nosotros.
                </div>
            </div>
        </div>

        <!-- Pregunta 2 -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pregunta2" aria-expanded="false" aria-controls="pregunta2">
                    ¿Cómo puedo donar?
                </button>
            </h2>
            <div id="pregunta2" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body">
                    Puedes realizar donaciones a través de transferencia bancaria o PayPal. Visita nuestra página de donaciones para obtener más detalles sobre cómo hacer una donación.
                </div>
            </div>
        </div>

        <!-- Pregunta 3 -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pregunta3" aria-expanded="false" aria-controls="pregunta3">
                    ¿Qué necesito para adoptar una mascota?
                </button>
            </h2>
            <div id="pregunta3" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body">
                    Para adoptar una mascota, necesitarás completar un formulario de solicitud de adopción que encontraras en la pagina de adopciones al hacer click en la mascota que más te interese, una vez que mandes el formulario quedate atento a tu telefono, un miembro de la fundación se pondrá en contácto contigo.
                </div>
            </div>
        </div>

        <!-- Pregunta 4 -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pregunta4" aria-expanded="false" aria-controls="pregunta4">
                    ¿Qué debo hacer si encuentro un animal perdido?
                </button>
            </h2>
            <div id="pregunta4" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body">
                    Si encuentras un animal perdido, es importante actuar con precaución y asegurarte de tu seguridad y la del animal. Puedes intentar encontrar al propietario revisando si el animal tiene un collar con información de contacto, publicando en redes sociales locales, o contactandonos y trayendonos al animal a nuestro refugio.
                </div>
            </div>
        </div>

        <!-- Pregunta 5 -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pregunta5" aria-expanded="false" aria-controls="pregunta5">
                    ¿Qué debo hacer si ya no puedo cuidar a mi mascota?
                </button>
            </h2>
            <div id="pregunta5" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body">
                    Si te encuentras en una situación en la que ya no puedes cuidar a tu mascota, te recomendamos que te pongas en contacto con nosotros nuevamente para buscar ayuda. Evita abandonar a tu mascota y busca opciones de reubicación responsables.
                </div>
            </div>
        </div>

        <!-- Pregunta 6 -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pregunta6" aria-expanded="false" aria-controls="pregunta6">
                    ¿Qué debo hacer si encuentro a un animal en peligro?
                </button>
            </h2>
            <div id="pregunta6" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                <div class="accordion-body">
                    Si encuentras a un animal en peligro, como herido o en una situación peligrosa, es importante actuar con rapidez y precaución. Intenta contactarnos o puedes contactar a una organización de rescate de vida silvestre o una autoridad local para obtener ayuda y asistencia.
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include('../shared/footerPrincipal.php'); //llamando al archivo pie de página
?>