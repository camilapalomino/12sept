<?php

include("conexion.php");
$con = conexion();
$sql = "SELECT * FROM users";
$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Front</title>
</head>
<header>
    <h1>Hola mundo</h1>
</header>
<body>
    <div class="formulario_usuarios">
        <h1>Crear Usuarios</h1>
        <form action="insert.php" method="POST">
            <input type="text" name="nombre" placeholder="Nombre">
            <input type="text" name="apellido" placeholder="Apellido">
            <input type="text" name="usuario" placeholder="usuario">
            <input type="text" name="contraseña" placeholder="Contreña">
            <input type="text" name="email" placeholder="Email">

            <input type="submit" value="Agregar">
        </form>
    </div>

      <div class="formulario_usuarios">
        <th>Usuarios</th>
        <tr>Nombre</tr>
        <tr>Apellido</tr>
        <tr>Usuario</tr>
        <tr>Contraeña</tr> 
        <tr>Email</tr>
  </div>

  <?php while ($row = mysqli_fetch_array($query)): ?>
    <tr>
        <th><?= $row ['ID']?></th>
        <th><?= $row ['nombre']?></th>
        <th><?= $row ['apellido']?></th>
        <th><?= $row ['password']?></th>
        <th><?= $row ['email']?></th>
        <th><a href="update.php?id=<?= $row['ID']?>" class="users-table--edit">Editar</a></th>
        <th><a href="delete.php?id=<?= $row['ID']?>" class="users-tabla--delete">Eliminar</a></th>
    </tr>
<?php endwhile; ?>
</body>
</html>