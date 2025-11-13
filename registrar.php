<?php
// registrar.php - versión corregida y robusta

// ==============================
// CONFIGURACIÓN DE CONEXIÓN
// ==============================
$servername = "localhost";
$username   = "root";
$password   = "darchip001";
$dbname     = "lechoneria_bd";
$port       = 3307; // ajusta si usas otro puerto

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Verificar conexión
if ($conn->connect_error) {
    // Redirigir al index con mensaje de error
    header("Location: index.html?registro=error&msg=" . urlencode("Error de conexión a la base de datos"));
    exit;
}

// ==============================
// PROCESAR FORMULARIO
// ==============================
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Recibir y limpiar datos
    $nombre  = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $celular = isset($_POST['celular']) ? trim($_POST['celular']) : '';
    $correo  = isset($_POST['correo']) ? trim($_POST['correo']) : '';

    // Validar campos vacíos
    if ($nombre === '' || $celular === '' || $correo === '') {
        header("Location: index.html?registro=error&msg=" . urlencode("Por favor, completa todos los campos."));
        exit;
    }

    // Validar formato de celular (10 dígitos)
    if (!preg_match('/^[0-9]{10}$/', $celular)) {
        header("Location: index.html?registro=error&msg=" . urlencode("El número de celular debe tener 10 dígitos."));
        exit;
    }

    // Validar formato de correo
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.html?registro=error&msg=" . urlencode("Correo electrónico inválido."));
        exit;
    }

    // ==============================
    // INSERTAR EN LA BASE DE DATOS
    // ==============================
    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, celular, correo) VALUES (?, ?, ?)");
    if (!$stmt) {
        header("Location: index.html?registro=error&msg=" . urlencode("Error en la preparación de la consulta."));
        exit;
    }

    $stmt->bind_param("sss", $nombre, $celular, $correo);

    if ($stmt->execute()) {
        // Éxito -> redirigir al index indicando success
        header("Location: index.html?registro=ok");
        $stmt->close();
        $conn->close();
        exit;
    } else {
        // Error al ejecutar la inserción
        header("Location: index.html?registro=error&msg=" . urlencode("Error al registrar el usuario."));
        $stmt->close();
        $conn->close();
        exit;
    }
}

// Si se entra aquí sin POST redirigimos al index
header("Location: index.html");
exit;
g