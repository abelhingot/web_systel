<?php
    $destinatario = 'informes@systel.pe';
    $nombre = $_POST ['nombre'];
    $apellido = $_POST ['apellido'];
    $email = $_POST ['email'];
    $celular = $_POST ['celular'];
    $servicio = $_POST ['servicio'];

    $asunto = "Enviado desde la página de Systel";
    $mensajeCompleto = "Deseo información del servicio: " . $servicio . "\nMi nombre es: " . $nombre . " " . $apellido . "\nEmail: " . $email . "\nCelular: " . $celular;
    mail( $destinatario, $asunto, $mensajeCompleto);
    header('Content-type: application/json');
    echo '{"resultado":true}';
?>