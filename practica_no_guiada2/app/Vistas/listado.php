<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Alumnos</title>
    <style>
        table { border-collapse: collapse; width: 50%; margin: 20px auto; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 5px 10px; text-decoration: none; background: #007bff; color: white; border-radius: 4px; }
        .alert { color: green; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Listado de Alumnos</h2>
    
    <?php if(isset($_GET['mensaje']) && $_GET['mensaje'] == 'actualizado'): ?>
        <p class="alert">Hemos actualizado al alumno</p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Edad</th>
                <th>Accion</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($alumnos as $alumno): ?>
            <tr>
                <td><?php echo htmlspecialchars($alumno['id']); ?></td>
                <td><?php echo htmlspecialchars($alumno['nombre']); ?></td>
                <td><?php echo htmlspecialchars($alumno['email']); ?></td>
                <td><?php echo htmlspecialchars($alumno['edad']); ?></td>
                <td>
                    <a href="index.php?accion=editar&id=<?php echo $alumno['id']; ?>" class="btn">Editar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>