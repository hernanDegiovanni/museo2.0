<?php
session_start();
require_once "../conexion.php";

$accion = isset($_REQUEST['accion']) ? $_REQUEST['accion'] : '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    switch($accion) {
        case 'crear':
            $nombre = mysqli_real_escape_string($conex, trim($_GET['nombre']));
            $apellido = mysqli_real_escape_string($conex, trim($_GET['apellido']));
            $fecha = mysqli_real_escape_string($conex, $_GET['fecha']);
            
            $query = "INSERT INTO donante (nombre, apellido, fecha) VALUES ('$nombre', '$apellido', '$fecha')";
            
            if(mysqli_query($conex, $query)) {
                $_SESSION['mensaje'] = 'Donante agregado exitosamente';
                $_SESSION['tipo_mensaje'] = 'success';
            } else {
                $_SESSION['mensaje'] = 'Error al agregar donante: ' . mysqli_error($conex);
                $_SESSION['tipo_mensaje'] = 'error';
            }
            break;
            
        case 'eliminar':
            $query = "UPDATE donante SET deleted = 1 WHERE idDonante = $id";
            
            if(mysqli_query($conex, $query)) {
                $_SESSION['mensaje'] = 'Donante eliminado exitosamente';
                $_SESSION['tipo_mensaje'] = 'success';
            } else {
                $_SESSION['mensaje'] = 'Error al eliminar donante: ' . mysqli_error($conex);
                $_SESSION['tipo_mensaje'] = 'error';
            }
            break;
            
        case 'recuperar':
            $query = "UPDATE donante SET deleted = 0 WHERE idDonante = $id";
            
            if(mysqli_query($conex, $query)) {
                $_SESSION['mensaje'] = 'Donante recuperado exitosamente';
                $_SESSION['tipo_mensaje'] = 'success';
            } else {
                $_SESSION['mensaje'] = 'Error al recuperar donante: ' . mysqli_error($conex);
                $_SESSION['tipo_mensaje'] = 'error';
            }
            break;
    }
} catch(Exception $e) {
    $_SESSION['mensaje'] = 'Error: ' . $e->getMessage();
    $_SESSION['tipo_mensaje'] = 'error';
}

mysqli_close($conex);
header('Location: admin_donantes.php');
exit;
?>