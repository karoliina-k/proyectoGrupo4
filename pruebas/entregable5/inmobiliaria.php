<?php
session_start(); // Se recupera la sesión iniciada

if (!isset($_SESSION['usuario'])) { // Se comprueba si la sesión del usuario no existe

    header("Location: login.php"); // Se redirige al login si no existe la sesión
    exit; // Se detiene la ejecución

}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inmobiliaria</title>
    
    <link rel="stylesheet" href="style.css">

</head>

<body>
<!--Página 01_Login-->
<div>
<form action="/login" method="post">

    <h2>Inicio de sesión</h2>

    <div>
       <label for="username">Usuario o mail</label> 
       <input type="text" id="username" name="username" placeholder="ejemplo Juan"></input>
    </div>
    
    <div>
       <label for="password">Contraseña</label> 
       <input type="password" id="password" name="password" placeholder="**********************" required></input>
    </div>
   
    <div>
    <p>Si no tienes cuenta <a href="/registro">regístrate</a></p>
    <p><a href="/recuperar-contrasena">Recuperar contraseña</a></p>
    </div>

    <button type="submit">Iniciar sesión</button>

</form>
</div>

<!--Página 02_Registro-->
<div>

<form action="/registro" method="post">

    <h2>Registrarse</h2>

    <div>
       <label for="name">Nombre *</label> 
       <input type="text" id="name" name="name" placeholder="ejemplo Juan"></input>
    </div>

    <div>
       <label for="email">Correo electrónico *</label> 
       <input type="email" id="email" name="email" placeholder="juan@gmail.com"></input>
    </div>
    
    <div>
       <label for="password">Contraseña *</label> 
       <input type="password" id="password" name="password" placeholder="**********************" required minlength="8" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9].{8,})"></input>
    </div>

    <div>
       <label for="password">Confirmar contraseña *</label> 
       <input type="password" id="confirm_password" name="password" placeholder="**********************" required minlength="8" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9].{8,})"></input>
    </div>
   
    <div>
    <p>
        La contraseña debe tener al menos: 8 caracteres, una mayúscula, una minúscula y un número<br>
    *  Campos obligatorios
    </p>
    </div> 
   
    <h4>Tipo de usuario</h4><br>
<div>
    <label class="opcion-usuario">
    <input type="radio" name="eleccion" value="opcion1">Propietario
</label>

<label class="opcion-usuario">
    <input type="radio" name="eleccion" value="opcion2">Inquilino
</label>
</div>

    <button type="submit">Registrarse</button>

</form>
<p>¿Ya tienes cuenta?<a href="/login">Iniciar sesión</a>
</p>

</div>

<!--Página 03_Inicio Inquilino-->

<div>
<h2>Inicio Inquilino</h2>

<p>
Has iniciado sesión como Inquilino<br>
<a href="cerrar_sesion.php">Cerrar sesión</a>
</p>

<div>
<button type="submit">Buscar Alojamiento</button>
<button type="submit">Publicar Demanda</button><br>
<button type="submit">Mis Demandas</button>
<button type="submit">Mis Consultas</button>
</div>
</div>

<!--Página 04_Buscar_Alojamiento-->
<div>
<h2>Buscar Alojamiento</h2>
<p>
Has iniciado sesión como Inquilino        
Inicio > Buscar alojamiento <br>
<a href="/login">Cerrar sesión</a>
</p>
<div>
<h4>1 - Tipo de Alojamiento</h4>
<div>
    <label class="opcion-alojamiento">
    <input type="radio" name="eleccion" value="opcion1">Piso
</label>

<label class="opcion-alojamiento">
    <input type="radio" name="eleccion" value="opcion2">Habitación 
</label><br>
<h4><label for="zona">2 - Zona</label></h4>

<select name="zona" id="zona">
    <option value="zona0">Seleccionar la Zona</option>
<option value="zona1">Barcelona Sants</option>
<option value="zona2">Ciutat Vella</option>
</select>

<h4><label for="precio">3 - Precio</label></h4>

<select name="precio" id="precio">
    <option value="precio0">Precio mínimo</option>
<option value="precio1">25.000€</option>
<option value="precio2">50.000€</option>
</select>
<br>
<select name="precio" id="precio">
    <option value="precio100">Precio máximo</option>
<option value="precio1">5.000.000€</option>
<option value="precio2">10.000.000€</option>
</select>
<br>
<button type="submit">Buscar Alojamiento</button>
</div>

</div>

<div>
    <!--Página 05_Detalle_Alojamiento-->
    <h2>Detalle Alojamiento</h2>
    <p>Has iniciado sesión como Inquilino        
Inicio > Buscar alojamiento >  Detalle alojamiento<br>
<a href="/login">Cerrar sesión</a></p><br>
<img src="/imagenes/623f895f6f5db6813f8a97cc5ee32bcb1bec9e46.jpg" alt="Foto piso Barcelona Sants">
<div class="detalle-alojamiento">
<h4>Tipo de alojamiento</h4>
<div class="detalle_caractísticas">Piso</div>
<h4>Precio</h4>
<div class="precios-destacados">650  €/mes</div></p>
<h4>Características</h4>
<div class="detalle_caractísticas">3 hab., 1 baño, 85 m²</div>
<h4>Zona</h4>
<div class="detalle_caractísticas">Barcelona Sants</div>
<h4>Descripción</h4>
<div class="detalle_caractísticas">Piso luminoso y amoblado</div>
<h4>Condiciones</h4>
<div class="detalle_caractísticas">Gastos incluidos. No fumadores</div>
 
<button type="submit">Solicitar Consulta</button>
<a href=index.html class="boton-buscar">Volver a buscar alojamiento</a>

<!--Página 6_Solicitar Consulta-->
<h2>Solicitar Consulta</h2>
<p>Has iniciado sesión como Inquilino        
Inicio > Buscar alojamiento >  Detalle alojamiento > Solicitar consulta<br>
<a href="/login">Cerrar sesión</a></p><br>

<div class="resumen_alojamiento_consultado">
 alt="Foto piso Barcelona Sants">

<h4>Alojamiento consultado</h4>
<div class="detalle_caractísticas">Piso</div>
<h4>Precio</h4>
<div class="precios-destacados">650  €/mes</div>
<h4>Características</h4>
<div class="detalle_caractísticas">3 hab., 1 baño, 85 m²</div>
<h4>Zona</h4>
<div class="detalle_caractísticas">Barcelona Sants</div>

<img src="/imagenes/623f895f6f5db6813f8a97cc5ee32bcb1bec9e46.jpg">

</div>
<div class="mensaje_al_propietario">
<h4>Mensaje al propietario</h4> 
<input type="text" placeholder="ejemplo
Cuantos meses de fianza debo depositar?
Gracias"><br>

<button type="submit">Enviar consulta propietario</button>
<a href=index.html class="boton-detalle">Volver al detalle del alojamiento</a>

</div>
</div>

<!--Página 07_Inicio_Propietario-->

<div>
<h2>Inicio Propietario</h2>

<p>
Has iniciado sesión como Propietario<br>
<a href="/login">Cerrar sesión</a>
</p>

<div>
<button type="submit">Publicar Alojamiento</button>
<button type="submit">Mis Alojamientos</button><br>
<button type="submit">Consultas Recibidas</button>
<button type="submit">Explorar Demandas</button>
</div>
</div>

<!--Página 08_Publicar_Alojamiento-->
<div>

<form action="/login" method="post">

    <h2>Publicar Alojamiento</h2>

    <p>Has iniciado sesión como Propietario        
Inicio >Publicar Alojamiento<br>
<a href="/login">Cerrar sesión</a></p><br>

<div>
        <h4>Tipo de Alojamiento</h4><br>

    <label class="opcion-alojamiento">
    <input type="radio" name="eleccion" value="opcion1">Piso
</label>

<label class="opcion-alojamiento">
    <input type="radio" name="eleccion" value="opcion2">Habitación 
</label><br>

    <div>
       <label for="name">Zona *</label> 
       <input type="text" id="name" name="name" placeholder="ejemplo Barcelona Sants"></input>
    </div>

    <div>
       <label for="name">Precio *</label> 
       <input type="text" id="name" name="name" placeholder="ejemplo 2000 €/mes"></input>
    </div>

    <div>
       <label for="name">Características *<label> 
       <input type="text" id="name" name="name" placeholder="ejemplo 3 hab., lumioso y amueblado"></input>
    </div>

    <div>
       <label for="name">Condiciones *</label> 
       <input type="text" id="name" name="name" placeholder="ejemplo Gastos incluidos. No fumadores"></input>
    </div>

    <div>
       <label for="fotografia">Publicar fotografías *</label> 
       <input type="file" id="foto" name="fotografia" placeholder="+ Añadir fotografías"></input>
    </div>
   
    <div>
    <p>
    *  Campos obligatorios
    </p>
    </div> 
   

    <button type="submit">Publicar Alojamiento</button>
    <a href=index.html class="boton-inicio">Volver al Inicio</a>
</form>
</div>

 <!--Página 09_Consultas_Recibidas-->
    <h2>Consultas  Recibidas</h2>
    <p>Has iniciado sesión como Propietario           
Inicio >  Consultas recibidas <br>
<a href="/login">Cerrar sesión</a></p><br>

<div class="zona">
<h4>Alojamiento</h4>
<h4>Zona</h4>
<div class="detalle_caractísticas">Barcelona Sants</div>
<h4>mensaje_del_inquilino</h4>
<div class="detalle_caractísticas">Mensaje del Inquilino</div>
<p>Cuantos meses de fianza debo depositar?
Gracias</p>
    <button type="submit">Responder Consulta</button><br>
    <button type="submit">Ver Consulta</button>
    <a href=index.html class="boton-inicio">Volver al Inicio</a>



</body>
</html>