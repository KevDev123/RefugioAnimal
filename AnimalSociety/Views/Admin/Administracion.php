<?php
    $title_page = 'Administradores'; //Nombre de la pestaña   
    require_once('../../Models/config.php'); //Esta ruta va a cambiar dependiendo de donde esten creando la vista
    include('../shared/header.php'); //llamando al con el header de la página
    include('../shared/menuAdmin.php'); //llamando al con el header de la página
    include('../../Models/bd.php');
?>

<?php    
    include('../shared/footer.php'); //llamando al archivo pie de página
?>