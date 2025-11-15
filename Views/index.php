<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca-Login</title>
    <link rel="stylesheet" href="<?php echo base_url;?>Assets/css/styles.css">
</head>
<body>
    <div class="login-container">
        <h1>Iniciar Sesión</h1>
        <form id="frmLogin">
            <label for="user">Usuario</label>
            <input type="text" id="user" name="user" placeholder="Ingrese Su Usuario" required>
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Ingrese Su Contraseña" required>
            <br>
            <div class="alert alert-danger text-center d-none" id="alert" role="alert" ></div>
            <button type="submit" onclick="frmLogin(event);">Entrar</button>
        </form>
    </div>
<script>
    const base_url = "<?php echo base_url; ?>";
</script>
<script src="<?php echo base_url;?>Assets/js/login.js"></script>  
</body>
</html>