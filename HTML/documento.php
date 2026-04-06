<?php
// Verificamos si los datos se enviaron por el método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recibimos los datos y aplicamos limpieza básica para seguridad
    $nombre     = htmlspecialchars($_POST['nombre']     ?? 'No proporcionado');
    $correo     = htmlspecialchars($_POST['correo']     ?? 'No proporcionado');
    $sexo       = (isset($_POST['sexo']) && $_POST['sexo'] == 'M') ? 'Masculino' : 'Femenino';
    $boletin    = isset($_POST['boletin']) ? 'Sí' : 'No';
    $comentario = nl2br(htmlspecialchars($_POST['comentario'] ?? ''));
    $carrera_id = $_POST['carrera'] ?? '0';
    $promedio   = htmlspecialchars($_POST['promedio']   ?? '0');
    $fecha      = htmlspecialchars($_POST['fecha']      ?? 'No proporcionada');

    // Mapeo de la carrera
    $carreras = [
        "1" => "Ing. Informática",
        "2" => "Ing. Computación"
    ];
    $nombreCarrera = $carreras[$carrera_id] ?? "No seleccionada";

    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Datos Recibidos</title>
    </head>
    <body>
        <h1>Confirmación de Recepción (PHP)</h1>
        
        <p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
        <p><strong>Correo:</strong> <?php echo $correo; ?></p>
        <p><strong>Género:</strong> <?php echo $sexo; ?></p>
        <p><strong>Suscrito al boletín:</strong> <?php echo $boletin; ?></p>
        <p><strong>Carrera:</strong> <?php echo $nombreCarrera; ?></p>
        <p><strong>Promedio:</strong> <?php echo $promedio; ?></p>
        <p><strong>Fecha de Nacimiento:</strong> <?php echo $fecha; ?></p>
        <p><strong>Comentario:</strong><br> <?php echo $comentario; ?></p>

        <br>
        <a href="javascript:history.back()">Volver al formulario</a>
    </body>
    </html>
    <?php
} else {
    echo "Acceso no autorizado.";
}
?>