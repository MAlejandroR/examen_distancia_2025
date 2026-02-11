
<!DOCTYPE HTML>
<html>
<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <link rel="stylesheet" href="./css/style.css" type="text/css">
    <title> Agenda de contactos</title>
</head>
<header>
    Agenda de contactos: sin contactos actualmente</header>
<body>

<div class="listado_contactos">
    <div class="center">LISTADO DE CONTACTOS</div>
    <hr>
    <div class="center">
        Agenda sin contactos    </div>
</div>
<!-- Creamos el formulario para insertr los nuevos datos-->
<fieldset>
    <legend>Nuevo Contacto</legend>
    <form action=/dwes/practicas/agenda/index.php method="post">
        <br>
        <label for="nombre">Nombre</label><input type="text" name="nombre" size="15"/><br/>
        <label for="telefono">Teléfono </label><input type="text" name="telefono" size="15"/><br/>
        <input type="submit" value="Añadir contacto" name="enviar">
        <input type="submit" value="Eliminar contactos" name="enviar" disabled >

        <!-- Metemos los contactos existentes  ocultos en el formulario-->
    </form>
</fieldset>
<div style="clear:both ">
    <hr/>
</div>

</body>

</html>
