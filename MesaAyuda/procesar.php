<?php
session_start();

/* Captura de datos */

$nombre = $_POST['nombre'];
$departamento = $_POST['departamento'];
$categoria = $_POST['categoria'];
$descripcion = trim($_POST['descripcion']);

/* Validación */

if(empty($descripcion)){
    die("Error: Debes describir el problema.");
}

/* Generar ticket */

$numeroTicket = rand(1000,9999);

/* Guardar en sesión */

$_SESSION['ticket_actual'] = [
    'ticket' => $numeroTicket,
    'nombre' => $nombre,
    'departamento' => $departamento,
    'categoria' => $categoria
];

/* Redirección */

header("Location: comprobante.php");
exit;
?>