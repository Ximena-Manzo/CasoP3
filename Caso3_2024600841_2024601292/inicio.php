<?php 
session_start();
//Incluimos el archivo de la conexión a la base de datos
include("db_conexion.php"); 

//Si el usuario no inicia sesión no tiene acceso a la pagina de inicio
if(!isset($_SESSION['user'])) {
    echo "<h1>No tienes acceso a esta página, inicia sesión</h1>";
    echo '<a id="regresar" href="login.php">Ir al login</a>';
    exit();
}

// Si se presiona el botón de cerrar sesión
if (isset($_POST['logout'])) {
//Se elimina la variable
    unset($_SESSION['user']);
//Se elimina la cookie
    setcookie('user', '', time() - 3600);
//Redirige al login
    header("Location: login.php");
    exit();
}

// Agregar Producto
if(isset($_POST['agregar'])) {
//Se obtinen los valores del formulario
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
//Insertamos el producto en la base de datos
    $conn->query("INSERT INTO productos (nombre, descripcion, precio) VALUES ('$nombre', '$descripcion', '$precio')");
}

// Eliminar Producto
if(isset($_GET['eliminar'])) {
//Se obtiene el id del producto que queremos eliminar
    $id = $_GET['eliminar'];
//Se elimina el producto de la tabla
    $conn->query("DELETE FROM productos WHERE id=$id");
//Redirige a la pagina para actualizar la tabla
    header("Location: inicio.php");
    exit();
}

// Editar Producto
if(isset($_POST['editar'])) {
//Se obtinen los valores del formulario
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
//Se actualiza el producto con los cambios
    $conn->query("UPDATE productos SET nombre='$nombre', descripcion='$descripcion', precio='$precio' WHERE id=$id");
}

// Obtener Productos
//Se realiza una consulta para obtener la tabla completa de productos
$productos = $conn->query("SELECT * FROM productos");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Inicio</title>

    <style>
        body {
            font-family: Century Gothic, Arial;
            background-image: url("fondo.jpg");
            background-size: cover;
            background-position: center;
            font-size: 18px;
        }
        h1 {
            font-size: 40px;
            color: #422236;
            text-align: center;
        }
        h2 {
            color: #9C5F88;
            text-align: center;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: #fff;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #BF97AE;
        }

        tr:nth-child(even) {
            background-color: #DEDEDE;
        }

        input, textarea {
            width: 90%;
            padding: 5px;
            font-size: 16px;
        }
        #titulo {
            background-color: #D4C3CC;
            width: 500px;
            margin: 0 auto;
            border-radius: 100px;
        }
        .formulario {
            width: 400px;
            margin: 30px auto;
            background-color: #DEADCB;
            padding: 20px;
            border-radius: 10px;
        }
        .boton {
            font-family: Century Gothic, Arial;
            font-size: 14px;
            background-color: #B36891;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }
        .boton:hover {
            background-color: #B52121;
        }
        .btn_rosa {
            font-family: Century Gothic, Arial;
            font-size: 14px;
            background-color: #EDB2D0;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn_rosa:hover {
            background-color: #BA8FA6;
        }
        .logout {
            display: block;
            width: 120px;
            margin: 20px auto;
            background-color: #B33D3D;
        }
    </style>
</head>
<body>

<br>
<br>

<div id="titulo">

<h1>Tiendita de la esquina</h1>
<!-- Muestra el nombre de usuario -->
<h2>Bienvenida: <?php echo $_SESSION['user']; ?></h2>
    </div>

<br><br>



<!-- Tabla de Productos -->
<h2>Lista de Productos</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Precio</th>
        <th>Acciones</th>
    </tr>
<!-- Ciclo para recorrer cada producto de la base de datos -->
    <?php while($fila = $productos->fetch_assoc()) { ?>
    <tr>
        <form method="POST">
<!-- Formulario de los productos con posibilidad de editar -->
            <td><?php echo $fila['id']; ?></td>
            <td><input type="text" name="nombre" value="<?php echo $fila['nombre']; ?>"></td>
            <td><input type="text" name="descripcion" value="<?php echo $fila['descripcion']; ?>"></td>
            <td><input type="number" step="0.01" name="precio" value="<?php echo $fila['precio']; ?>"></td>
            <td>
<!-- Campo oculto para no poder editar el id del producto -->
                <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
                <button class="btn_rosa" type="submit" name="editar">Actualizar</button>
                <!-- Botón de eliminar -->
<a href="#" 
   class="boton" 
   style="background-color:#B33D3D;" 
   onclick="confirmarEliminacion(<?php echo $fila['id']; ?>)">
   Eliminar
</a>

            </td>
        </form>
    </tr>
    <?php } ?>
</table>


<!-- Formulario Para Agregar Producto -->

    <h2>Agregar nuevo producto</h2>

<div class="formulario">
    <form method="POST">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br><br>
        <label>Descripción:</label><br>
        <textarea name="descripcion" required></textarea><br><br>
        <label>Precio:</label><br>
        <input type="number" step="0.01" name="precio" required><br><br>
        <button type="submit" name="agregar" class="boton">Agregar</button>
    </form>
</div>


<h2>Cerrar sesión de tu cuenta</h2>
<!-- Botón de cerrar sesión -->
<form method="POST" style="text-align:center;">
    <button type="submit" name="logout" class="boton logout">Cerrar sesión</button>
</form>


<!-- Script de SweetAlert para confirmacion de eliminar prod -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmarEliminacion(id) {
  Swal.fire({
    title: "¿Seguro que deseas eliminar este producto?",
    text: "Esta acción no se puede deshacer.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#B33D3D",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Sí, eliminar",
    cancelButtonText: "Cancelar"
  }).then((result) => {
    if (result.isConfirmed) {
      // Mostrar mensaje de confirmación moderna
      Swal.fire({
        title: "¡Eliminado!",
        text: "El producto ha sido eliminado correctamente.",
        icon: "success",
        confirmButtonColor: "#3085d6"
      }).then(() => {
        // Redirigir después de confirmar
        window.location.href = "inicio.php?eliminar=" + id;
      });
    }
  });
}
</script>



</body>
</html>