<?php
// Obtener los valores de latitud y longitud del formulario
$latitude = $_POST['latitude'];
$longitude = $_POST['longitude'];

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ci-cobranza2";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insertar la ubicación en la base de datos
$sql = "INSERT INTO ubicaciones (latitude, longitude) VALUES ('$latitude', '$longitude')";

if ($conn->query($sql) === TRUE) {
    echo "La ubicación ha sido guardada correctamente en la base de datos. ";
    echo '<a href="https://www.google.com/maps?q=' . $latitude . ',' . $longitude . '" target="_blank">Ver en Google Maps</a>';
} else {
    echo "Error al guardar la ubicación en la base de datos: " . $conn->error;
}

$conn->close();
?>