<?php
// procesar.php
require_once 'Conexion.php';
$conexion = new Conexion();
$pdo = $conexion->obtenerConexion();

// --- 1. VALIDACIÓN DEL LADO DE PHP (Punto 15) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Función de saneamiento básica
    function sanear($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $nombre_raw = sanear($_POST['nombre'] ?? '');
    $apellido_raw = sanear($_POST['apellido'] ?? '');
    $edad = filter_input(INPUT_POST, 'edad', FILTER_VALIDATE_INT); // Validación de tipo (Int)
    $sexo = sanear($_POST['sexo'] ?? '');
    $nacionalidad = sanear($_POST['nacionalidad'] ?? '');
    $pais_residencia_raw = sanear($_POST['pais_residencia'] ?? '');
    $observaciones = sanear($_POST['observaciones'] ?? '');
    $tema_interes = $_POST['tema_interes'] ?? [];

    $errores = [];

    if (!$nombre_raw || !$apellido_raw || !$edad || !$pais_residencia_raw) {
        $errores[] = "Todos los campos principales son obligatorios.";
    }
    if ($edad === false || $edad < 18) {
        $errores[] = "La edad debe ser un número entero válido (mínimo 18).";
    }

    if (!empty($errores)) {
        // Manejo de errores: Puedes redirigir o mostrar un mensaje
        die("Error de Validación: " . implode(", ", $errores));
    }

    // --- 2. FORMATO DE MAYÚSCULAS (Punto 16) ---
    // Al guardarse los nombres y apellidos deben empezar en mayúscula.
    $nombre = ucwords(strtolower($nombre_raw));
    $apellido = ucwords(strtolower($apellido_raw));
    $pais_residencia = ucwords(strtolower($pais_residencia_raw));


    try {
        // --- 3. INSERCIÓN DE DATOS ---

        // Buscar/insertar País de Residencia
        $stmt_pais = $pdo->prepare("INSERT INTO paises (nombre_pais) VALUES (?) ON DUPLICATE KEY UPDATE id_pais=LAST_INSERT_ID(id_pais)");
        $stmt_pais->execute([$pais_residencia]);
        $id_pais = $pdo->lastInsertId();
        // Si el país ya existía, se obtiene su ID con una consulta adicional (simplificación)
        if ($id_pais == 0) {
             $stmt_select = $pdo->prepare("SELECT id_pais FROM paises WHERE nombre_pais = ?");
             $stmt_select->execute([$pais_residencia]);
             $id_pais = $stmt_select->fetchColumn();
        }
        
        // Obtener ID del tema de interés (asumiendo que solo se seleccionó 'Correo Celular')
        $id_area = null;
        if (in_array('Correo Celular', $tema_interes)) {
            $stmt_area = $pdo->prepare("SELECT id_area FROM areas_interes WHERE nombre_area = 'Correo Celular'");
            $stmt_area->execute();
            $id_area = $stmt_area->fetchColumn();
        }

        // Insertar Datos del Inscriptor
        $sql = "INSERT INTO datos_inscripcion (nombre, apellido, edad, sexo, nacionalidad, id_pais_residencia, id_area_interes, observaciones) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $apellido, $edad, $sexo, $nacionalidad, $id_pais, $id_area, $observaciones]);

        echo "¡Inscripción exitosa! Redirigiendo al reporte...";
        // header("Location: reporte.php"); // Redirigir al reporte
    } catch (PDOException $e) {
        echo "Error al guardar los datos: " . $e->getMessage();
    }
} else {
    header("Location: index.html");
}