<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Alumno</title>
    <style>
        form { width: 300px; margin: 20px auto; display: flex; flex-direction: column; gap: 10px; }
        input { padding: 8px; }
        button { padding: 10px; background: #28a745; color: white; border: none; cursor: pointer; }
        .volver { display: block; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Editar<?php echo $alumno['id']; ?></h2>
    
    <form action="index.php?accion=actualizar" method="POST">
        <input type="hidden" name="id" value="<?php echo $alumno['id']; ?>">
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($alumno['nombre']); ?>" required>
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($alumno['email']); ?>">
        <label>Edad:</label>
        <input type="number" name="edad" value="<?php echo htmlspecialchars($alumno['edad']); ?>" required>
        <button type="submit">Guardar</button>
    </form>

    <a href="index.php?accion=listar" class="volver">Volver</a>
</body>
</html>