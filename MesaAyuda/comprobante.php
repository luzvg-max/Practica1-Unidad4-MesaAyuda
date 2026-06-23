<?php
session_start();

/* Validación de seguridad */

if(!isset($_SESSION['ticket_actual'])){
    header("Location: index.php");
    exit;
}

$ticket = $_SESSION['ticket_actual'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante</title>
</head>
<body>

    <h1>Ticket Generado Correctamente</h1>

    <p>
        Se ha generado el Ticket #
        <strong><?php echo $ticket['ticket']; ?></strong>.
    </p>

    <p>
        El equipo de soporte atenderá la falla de
        <strong><?php echo $ticket['categoria']; ?></strong>
        reportada por
        <strong><?php echo $ticket['nombre']; ?></strong>
        del departamento de
        <strong><?php echo $ticket['departamento']; ?></strong>.
    </p>

    <br>

    <a href="cerrar.php">Cerrar Ticket / Finalizar Sesión</a>

</body>
</html>