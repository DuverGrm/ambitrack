<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrador</title>
    <link rel="stylesheet" href="css/login.css">

    <link rel="stylesheet" href="estilos_login.css">
</head>
<body>

<div class="container">
    <form action="procesar_login.php" method="POST" class="login-box">
        <h2>Administrador</h2>

        <div class="input-group">
            <label>Correo</label>
            <input type="email" name="correo" required>
        </div>

        <div class="input-group">
            <label>Contraseña</label>
            <input type="password" name="clave" required>
        </div>

        <button type="submit" class="btn">Ingresar</button><br><br>
        <a href="http://127.0.0.1:5501/index.html"><button type="button" class="btn">Atras</button></a>
    </form>
</div>

</body>
</html>
