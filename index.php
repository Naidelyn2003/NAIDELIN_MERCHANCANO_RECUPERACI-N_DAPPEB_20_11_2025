<?php
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conexion = conectarDB();
    $descripcion = trim($_POST['descripcion'] ?? '');
    $descripcion = strip_tags($descripcion);

    if ($descripcion !== '') {
        $stmt = $conexion->prepare('INSERT INTO tareas (descripcion) VALUES (?)');

        if ($stmt === false) {
            die('Error al preparar la consulta: ' . $conexion->error);
        }

        $stmt->bind_param('s', $descripcion);
        $stmt->execute();
        $stmt->close();
    }

    $conexion->close();
    header('Location: index.php');
    exit;
}

if (isset($_GET['delete_id'])) {
    $conexion = conectarDB();
    $id = intval($_GET['delete_id']);
    
    $stmt = $conexion->prepare('DELETE FROM tareas WHERE id = ?');
    if ($stmt) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
    
    $conexion->close();
    header('Location: index.php');
    exit;
}

if (isset($_GET['toggle_id'])) {
    $conexion = conectarDB();
    $id = intval($_GET['toggle_id']);
    
    $stmt = $conexion->prepare('UPDATE tareas SET completada = NOT completada WHERE id = ?');
    if ($stmt) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
    
    $conexion->close();
    header('Location: index.php');
    exit;
}

$conexion = conectarDB();

$consulta = 'SELECT * FROM tareas ORDER BY id DESC';
$resultado = $conexion->query($consulta);

$tareas = [];
if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $tareas[] = $fila;
    }
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestor de Tareas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h1 class="card-title text-center mb-4">Gestor de Tareas Pendientes</h1>
                        <form method="POST" class="mb-4">
                            <div class="mb-3">
                                <label for="descripcion" class="form-label">Descripción de la tarea</label>
                                <input type="text" class="form-control" id="descripcion" name="descripcion"
                                    placeholder="Escribe la nueva tarea" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Guardar Tarea</button>
                        </form>
                        <?php if (!empty($tareas)) : ?>
                            <ul class="list-group">
                                <?php foreach ($tareas as $tarea) : ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span class="<?php echo (isset($tarea['completada']) && $tarea['completada'] == 1) ? 'text-decoration-line-through' : ''; ?>">
                                            <?php echo htmlspecialchars($tarea['descripcion'] ?? ''); ?>
                                        </span>
                                        <div>
                                            <a href="?toggle_id=<?php echo $tarea['id']; ?>" class="btn btn-sm btn-success me-1">
                                                <?php echo (isset($tarea['completada']) && $tarea['completada'] == 1) ? 'Incompletar' : 'Completar'; ?>
                                            </a>
                                            <a href="?delete_id=<?php echo $tarea['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar esta tarea?');">
                                                Eliminar
                                            </a>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <div class="alert alert-info mb-0" role="alert">
                                No hay tareas pendientes registradas.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
</body>

</html>
