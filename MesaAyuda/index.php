<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mesa de Ayuda</title>
</head>
<body>

    <h1>Sistema de Mesa de Ayuda</h1>

    <form action="procesar.php" method="POST">

        <label>Nombre del Empleado:</label><br>
        <input type="text" name="nombre" required>
        <br><br>

        <label>Departamento:</label><br>
        <select name="departamento" required>
            <option value="Desarrollo">Desarrollo</option>
            <option value="Marketing">Marketing</option>
            <option value="Recursos Humanos">Recursos Humanos</option>
            <option value="Dirección">Dirección</option>
        </select>
        <br><br>

        <label>Categoría del Problema:</label><br>
        <select name="categoria" required>
            <option value="Hardware">Hardware</option>
            <option value="Software">Software</option>
            <option value="Redes">Redes</option>
        </select>
        <br><br>

        <label>Descripción de la falla:</label><br>
        <textarea name="descripcion" rows="5" cols="40"></textarea>
        <br><br>

        <input type="submit" value="Generar Ticket">

    </form>

</body>
</html>
