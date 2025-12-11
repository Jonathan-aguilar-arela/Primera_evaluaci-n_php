<?php
$errores = "";
$enviado = false;

if (isset($_POST["submit"])) {

    $nombre  = trim($_POST["nombre"] ?? "");
    $correo  = trim($_POST["correo"] ?? "");
    $mensaje = trim($_POST["mensaje"] ?? "");

    if (!empty($nombre)) {
        $nombre = filter_var($nombre, FILTER_SANITIZE_STRING);
    } else {
        $errores .= "Por favor ingresa un nombre.<br>";
    }

    if (!empty($correo)) {
        $correo = filter_var($correo, FILTER_SANITIZE_EMAIL);

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $errores .= "Por favor ingresa un correo valido.<br>";
        }
    } else {
        $errores .= "Por favor ingresa un correo.<br>";
    }

    if (!empty($mensaje)) {
        $mensaje = htmlspecialchars($mensaje);
    } else {
        $errores .= "Por favor ingresa el mensaje.<br>";
    }

    if ($errores === "") {
        $enviado = true;
        $nombre = "";
        $correo = "";
        $mensaje = "";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<title>Formulario de Contacto</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="contenedor0">
    <div class="contenedor1">
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" autocomplete="off">
            <div class="campo">
                <input 
                    type="text" 
                    id="nombre" 
                    name="nombre" 
                    placeholder="Nombre"
                    value="<?php echo isset($nombre) ? htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') : ''; ?>"
                >
            </div>
            <div class="campo">
                <input 
                    type="text" 
                    id="correo" 
                    name="correo" 
                    placeholder="Correo"
                    value="<?php echo isset($correo) ? htmlspecialchars($correo, ENT_QUOTES, 'UTF-8') : ''; ?>"
                >
            </div>
            <div class="campo mensaje">
                <textarea 
                    id="mensaje" 
                    name="mensaje" 
                    rows="10" 
                    placeholder="Mensaje"
                ><?php echo isset($mensaje) ? htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
            </div>
            <?php if ($enviado) : ?>
                <div class="alerta envio">
                    Enviado Correctamente
                </div>
            <?php elseif (!empty($errores)) : ?>
                <div class="alerta error">
                    <?php echo $errores; ?>
                </div>
            <?php endif; ?>
            <div class="boton">
                <input type="submit" name="submit" value="Enviar Correo" class="enviar">
            </div>
        </form>
    </div>
</div>
</body>
</html>
