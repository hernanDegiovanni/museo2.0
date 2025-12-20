<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre  = htmlspecialchars($_POST['nombre']);
    $email   = htmlspecialchars($_POST['email']);
    $asunto  = htmlspecialchars($_POST['asunto']);
    $mensaje = htmlspecialchars($_POST['mensaje']);

    echo "<h2>Mensaje enviado correctamente</h2>";
    echo "<p><strong>Nombre:</strong> $nombre</p>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Asunto:</strong> $asunto</p>";
    echo "<p><strong>Mensaje:</strong> $mensaje</p>";
    echo "<a href='contacto.php'>Volver</a>";
}
  ?>


<!-- (Opcional) Enviar el email realmente 
Esto depende de que el servidor tenga mail habilitado

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre  = $_POST['nombre'];
    $email   = $_POST['email'];
    $asunto  = $_POST['asunto'];
    $mensaje = $_POST['mensaje'];

    $para = "tucorreo@ejemplo.com";
    $contenido = "Nombre: $nombre\nEmail: $email\n\nMensaje:\n$mensaje";
    $headers = "From: $email";

    if (mail($para, $asunto, $contenido, $headers)) {
        echo "Mensaje enviado correctamente";
    } else {
        echo "Error al enviar el mensaje";
    }
} //-->
