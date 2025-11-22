<?php
// reporte.php
require_once 'Conexion.php';
$conexion = new Conexion();
$pdo = $conexion->obtenerConexion();

try {
    // Consulta SQL con JOIN para obtener los nombres de los países y áreas
    $sql = "SELECT i.nombre, i.apellido, i.edad, i.sexo, p.nombre_pais, a.nombre_area, i.observaciones, i.fecha_inscripcion
            FROM datos_inscripcion i
            LEFT JOIN paises p ON i.id_pais_residencia = p.id_pais
            LEFT JOIN areas_interes a ON i.id_area_interes = a.id_area
            ORDER BY i.fecha_inscripcion DESC";
            
    $stmt = $pdo->query($sql);
    $inscritos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error al cargar el reporte: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Inscripciones</title>
    <link rel="stylesheet" href="styles.css"> </head>
<body>
    <header>
        <h2>📋 Reporte de Datos de Inscritos</h2>
    </header>
    
    <?php if (count($inscritos) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Nombre Completo</th>
                <th>Edad</th>
                <th>Sexo</th>
                <th>País de Residencia</th>
                <th>Área de Interés</th>
                <th>Fecha Inscripción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($inscritos as $fila): ?>
            <tr>
                <td><?php echo $fila['nombre'] . ' ' . $fila['apellido']; ?></td>
                <td><?php echo $fila['edad']; ?></td>
                <td><?php echo $fila['sexo']; ?></td>
                <td><?php echo $fila['nombre_pais']; ?></td>
                <td><?php echo $fila['nombre_area'] ?? 'N/A'; ?></td>
                <td><?php echo $fila['fecha_inscripcion']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No hay inscripciones registradas todavía.</p>
    <?php endif; ?>

    <footer>
        <p><a href="index.html">Volver al Formulario</a></p>
        <p>Copyright © 2025 iTech. All rights reserved.</p>
    </footer>
</body>
</html>