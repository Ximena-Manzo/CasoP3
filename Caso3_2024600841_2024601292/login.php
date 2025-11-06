<?php
session_start();

if(isset($_SESSION['user'])) {
	header("Location: inicio.php");
}

//Variables vacias
$usuario_guardado = '';
$contrasena_guardada =  '';


//Recuerda al usuario y contraseña
if (isset($_COOKIE['usuario'])) { 
	$usuario_guardado = $_COOKIE['usuario'];
}

if (isset($_COOKIE['contrasena'])) {
	$contrasena_guardada = $_COOKIE['contrasena'];
}

//Verificar las credenciales
	if (isset($_POST['enviar'])) {
		$usuario = $_POST['usuario'];
		$contrasena = $_POST['contrasena'];

		if ($usuario == 'macarena' AND $contrasena == '1234') {
			$_SESSION['user'] = $usuario;

			//CHECKBOX ACTIVADO
			if (isset($_POST['cajita'])) {
				setcookie('usuario',$usuario, time()+300);
				setcookie('contrasena',$contrasena, time()+300);
			} else {

			//CHECKBOX DESACTIVADO
				setcookie('usuario', '', time()-300);
				setcookie('contrasena', '', time()-300);
			}

			header("Location: inicio.php");
		}else {
			header("Location: error.php");
		}

	}
 ?> 

<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8">
		<title>Login</title>


	<style>
		body {
            font-family: Century Gothic, Arial;
            background-image: url("fondo_login.jpg");
            background-size: cover;
            background-position: center;
            font-size: 18px;
		}

		input[type="submit"] {
			font-family: Century Gothic, Arial;
			background-color: #82004B;
			color: white;
			border: none;
			border-radius: 10px;
			padding: 10px 20px;
			font-size: 18px;
			font-weight: 600;
			display: block;
			margin: 25px auto 0;
			width: 450px;
		}

		input[type="submit"]:hover {
			background-color: #540231;
			color: black;
		}
		h1{
			font-family: Century Gothic, Arial;
			color: #82004B;
			font-size: 40px;
			font-weight: 600;
			text-align: center;
			margin-top: 100px;
		}
		div{
			background-color: rgba(255, 255, 255, 0.9);
			padding: 40px 50px;
			border-radius: 15px;
			box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
			width: 340px;
			text-align: left;
			margin: 0 auto;
		}
		label{
			display: block;
			font-size: 16px;
			font-weight: 500;
			color: #333;
			margin-bottom: 5px;
			margin: 0 auto;
		}
		input[type="text"], input[type="password"] {
			width: 100%;
			padding: 10px;
			border-radius: 8px;
			border: 1px solid #F0C0DC;
			font-size: 16px;
			margin-bottom: 15px;
		}




	</style>

	</head>


<body>

<h1>
	Inicia Sesión
</h1>

	<div>
	<form action="" method="POST">
		<label>Usuario:</label>

		<!-- Si detecta cookie de usuario se escribe en el formulario -->

		<input type="text" name="usuario"
		<?php

		if ($usuario_guardado != '') {
			echo 'value="'. $usuario_guardado . '"';
		}
		?>>
		<br>
		<br>
		<label>Contraseña:</label>

		<!-- Si detecta cookie de contraseña se escribe en el formulario -->

		<input type="password" name="contrasena"
		<?php 
		if ($usuario_guardado != '') {
			echo 'value="'. $contrasena_guardada . '"';
		}
		?>>
		<br>
		<br>
		<label>
			<!-- Marca automaticamente el checkbox si es que se dejo activado -->
			<input type="checkbox" name="cajita"
			<?php if ($usuario_guardado != '') {
				echo 'checked'; 
			}
		?>> Recordarme
		</label>
		<br>
		</div>
		<input type="submit" name="enviar" value="Ingresar">
	</form>


</body>
</html>