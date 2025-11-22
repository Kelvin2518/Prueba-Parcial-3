<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Inscripción iTech</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Registro de Evento Tecnológico</h1>
    </header>
    <form action="procesar.php" method="POST">
        <fieldset>
            <legend>Datos Personales</legend>
            <label for="nombre">Nombre:</label><input type="text" id="nombre" name="nombre" required><br>
            <label for="apellido">Apellido:</label><input type="text" id="apellido" name="apellido" required><br>
            <label for="pais">País de Residencia:</label><input type="text" id="pais" name="pais_residencia" required><br>
            <label for="nacionalidad">Nacionalidad:</label><input type="text" id="nacionalidad" name="nacionalidad" required><br>
            <label for="edad">Edad:</label><input type="number" id="edad" name="edad" min="18" required><br>
            <label>Sexo:</label>
            <input type="radio" id="masc" name="sexo" value="M"><label for="masc">Masculino</label>
            <input type="radio" id="fem" name="sexo" value="F"><label for="fem">Femenino</label><br>
        </fieldset>

        <fieldset>
            <legend>Intereses y Consulta</legend>
            <label>Tema Tecnológico que le gustaría aprender:</label>
            <input type="checkbox" id="correo_celular" name="tema_interes[]" value="Correo Celular"><label for="correo_celular">Correo Celular</label><br>
            <label for="obs">Observaciones o Consulta:</label><br>
            <textarea id="obs" name="observaciones"></textarea><br>
        </fieldset>

        <button type="submit">Inscribirse</button>
    </form>

    <footer>
        <p>Copyright © 2025 iTech. All rights reserved. | Contacto: info@itech.com</p>
    </footer>
</body>
</html>
