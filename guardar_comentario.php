<?php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "comentarios");

// Verificar conexión
if ($conexion->connect_error) {
  die("Error de conexión: " . $conexion->connect_error);
}

// Recibir datos del formulario
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$calificacion = $_POST['calificacion'];
$comentarios = $_POST['comentarios'];

// Insertar datos en la tabla
$sql = "INSERT INTO opiniones (nombre, correo, calificacion, comentarios)
        VALUES ('$nombre', '$correo', '$calificacion', '$comentarios')";

// Confirmar resultado
if ($conexion->query($sql) === TRUE) {
  echo "
  <body style='font-family: Poppins, sans-serif; background-color: #fff7e6; text-align:center; margin-top:100px;'>
    <h2 style='color:#e65100;'>¡Gracias por tu opinión!</h2>
    <p style='font-size:18px;'>Tu comentario ha sido registrado con éxito.</p>
    <a href='index.html' style='display:inline-block; margin-top:20px; padding:10px 20px; background-color:#ff6f00; color:white; text-decoration:none; border-radius:8px;'>Volver al sitio</a>
  </body>
  ";
} else {
  echo "Error: " . $conexion->error;
}

// Cerrar conexión
$conexion->close();
?>
