<?php
$title_page = 'Sobre Nosotros'; //Nombre de la pestaña    
require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
include('../shared/header.php'); //llamando al con el header de la página
include('../shared/menuPrincipal.php'); //llamando al archivo con el menú de la página

echo '<style>
.carousel-inner img {
    height: 300px; /* Ajusta la altura del carrusel*/
    object-fit: contain; /*aspecto original y cubre el contenedor */
}

/* Alinea verticalmente el contenido de los contenedores */
.container-fluid .row {
    margin-top: 20px;
}

.Fondo {
    background-image: url(../../Content/img/Principal/huellas.jpg);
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

<div id="carouselMascotas" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselMascotas" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselMascotas" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselMascotas" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="../../Content/img/Principal/voluntarios.jpg" class="d-block w-100" alt="Imagen 1">
                </div>
                <div class="carousel-item">
                    <img src="../../Content/img/Principal/Gato1.jpg" class="d-block w-100" alt="Imagen 2">
                </div>
                <div class="carousel-item">
                    <img src="../../Content/img/Principal/perro1.jpg" class="d-block w-100" alt="Imagen 3">
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="row justify-content-center align-items-center" style="margin-bottom: 100px;">
                    <!-- Primer contenedor -->
                    <div class="row" style="margin-bottom: 100px;">
                        <div class="col-md-6">
                            <img src="../../Content/img/Principal/gatovision.jpg" class="img-fluid" alt="Imagen">
                        </div>
                        <div class="col-md-6">
                            <h2>Visión</h2>
                            <p>
                                Luchar por el bienestar y protección de los animales rescatados en abandono
                                y maltrato para su posterior adopción, garantizando un hogar seguro. Además de
                                promover conciencia a la sociedad sobre el amor, respeto y responsabilidad hacia ellos.
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">

                            <h2>Misión</h2>
                            <p>
                                Nos visualizamos como una comunidad comprometida que brinda un refugio seguro y amoroso
                                para cada animal desamparado que cruza nuestras puertas. Nos esforzamos por construir un mundo
                                donde ningún animal sufra en soledad, donde cada perro y gato abandonado encuentre compasión,
                                atención médica y la oportunidad de encontrar un hogar amoroso para siempre. Nuestra visión es
                                un futuro donde la compasión y el cuidado hacia los animales sean una parte integral de nuestra
                                sociedad, y donde la vida de cada animal importe y sea valorada.
                            </p>
                        </div>
                        <div class="col-md-6">
                            <img src="../../Content/img/Principal/perromision.jpg" class="img-fluid" alt="Imagen">
                        </div>
                    </div>
                </div>
                <div class="container-fluid">
                    <div class="row justify-content-center align-items-center ">
                        <div class="col-lg-12">
                            <!-- Segundo contenedor -->
                            <div class="row">
                                <div class="col-md-6">
                                    <h2>Nuestra Historia</h2>
                                    <p>
                                        Una tarde de primavera, tres amigos, Ana, Carlos y María,
                                        se encontraban conversando sobre su amor compartido por los animales.
                                        Cada uno tenía su propia historia de rescate y cuidado de mascotas
                                        abandonadas. En medio de risas y café, surgió la idea de crear un refugio
                                        para animales necesitados en su comunidad.
                                    </p>
                                    <p>
                                        Con una determinación inquebrantable y una pasión ardiente, decidieron convertir
                                        esa idea en realidad. Buscaron incansablemente un lugar adecuado para comenzar su misión.
                                        Finalmente, encontraron una pequeña casa con un gran patio trasero, perfecta para albergar
                                        a los animales sin hogar.
                                    </p>
                                    <p>
                                        Con sus propios ahorros y la ayuda de donaciones generosas de amigos y familiares, los tres
                                        amigos hicieron todo lo posible para transformar esa modesta casa en un refugio acogedor.
                                        Llenaron el patio con jaulas, casetas y áreas de juego para los animales. Además, se aseguraron
                                        de que la casa estuviera equipada con todo lo necesario para cuidar adecuadamente a sus
                                        nuevos huéspedes.
                                    </p>
                                    <p>
                                        El día de la inauguración del refugio fue un momento de alegría y emoción para Ana, Carlos,
                                        María y toda la comunidad. Los vecinos se unieron para apoyar su noble causa, ofreciendo
                                        voluntariado y donaciones de alimentos y suministros.
                                    </p>
                                    <p>
                                        Con el tiempo, el pequeño refugio creció, gracias al arduo trabajo y al amor incondicional
                                        de sus fundadores. Se convirtió en un santuario para animales necesitados, donde cada
                                        criatura recibía amor, cuidado y una segunda oportunidad en la vida. Y así, la pequeña
                                        semilla plantada por tres amigos creció y floreció, convirtiéndose en un faro de esperanza
                                        y compasión en su comunidad.
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <img src="../../Content/img/Principal/refugiohistoria.jpg" class="img-fluid" alt="Imagen">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include('../shared/footerPrincipal.php'); //llamando al archivo pie de página
?>