<?php
include 'config/Conexion.php';

// 1. Validar que el ID exista
if (!isset($_GET['id'])) {
    header("Location: listar_categorias.php");
    exit;
}

$id = $_GET['id'];

// 2. Obtener los datos actuales de la categoría
$stmt = $pdo->prepare("SELECT * FROM categorias WHERE id = ?");
$stmt->execute([$id]);
$categoria = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$categoria) {
    echo "Categoría no encontrada.";
    exit;
}

// 3. Procesar la actualización al enviar el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];

    try {
        $update = $pdo->prepare("UPDATE categorias SET nombre = ?, descripcion = ? WHERE id = ?");
        $update->execute([$nombre, $descripcion, $id]);
        
        // Redirigir con éxito
        header("Location: listar_categorias.php?msj=editado");
    } catch (PDOException $e) {
        echo "Error al actualizar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nexus Stock - Editar Categoría</title>
    <style>
        /* Reutilizamos tu estilo de body */
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientAnimation 15s ease infinite;
            padding-bottom: 40px;
        }

        @keyframes gradientAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            margin-top: 50px;
            text-align: center;
        }

        h2 { color: #333; margin-bottom: 20px; }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
        }

        .btn-guardar {
            background: #23a6d5;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            transition: 0.3s;
        }

        .btn-guardar:hover { background: #1b8eb8; }

        .btn-cancelar {
            display: block;
            margin-top: 15px;
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>

    <div class="container">
        <h2>✏️ Editar Categoría</h2>
        <form method="POST">
            <label style="display:block; text-align:left; font-weight:bold;">Nombre:</label>
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($categoria['nombre']); ?>" required>

            <label style="display:block; text-align:left; font-weight:bold;">Descripción:</label>
            <textarea name="descripcion" rows="4"><?php echo htmlspecialchars($categoria['descripcion']); ?></textarea>

            <button type="submit" class="btn-guardar">Guardar Cambios</button>
            <a href="listar_categorias.php" class="btn-cancelar">← Cancelar y volver</a>
        </form>
    </div>
</body>
</html>