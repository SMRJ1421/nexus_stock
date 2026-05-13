<?php 
include 'config/Conexion.php'; 

// 1. OBTENER LOS DATOS ACTUALES DEL PRODUCTO
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM public.productos WHERE id = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$producto) {
        die("Producto no encontrado.");
    }
}

// 2. PROCESAR LA ACTUALIZACIÓN (Cuando se presiona el botón Guardar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $categoria_id = $_POST['categoria_id'];
    $stock = $_POST['stock'];
    $precio = $_POST['precio'];

    try {
        $sql = "UPDATE public.productos SET nombre = ?, categoria_id = ?, stock = ?, precio = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $categoria_id, $stock, $precio, $id]);
        header("Location: listar_productos.php"); // Regresa al listado tras editar
    } catch (PDOException $e) {
        echo "<script>alert('Error al actualizar: " . $e->getMessage() . "');</script>";
    }
}

// 3. CARGAR CATEGORÍAS PARA EL SELECT
$categorias = $pdo->query("SELECT * FROM public.categorias ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nexus Stock - Editar Producto</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        @keyframes gradientAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        body {
            font-family: 'Inter', sans-serif;
            margin: 0; min-height: 100vh;
            display: flex; justify-content: center; align-items: center;
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientAnimation 15s ease infinite;
        }
        .container {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem; border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%; max-width: 450px;
        }
        h2 { text-align: center; color: #333; margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #666; font-weight: 600; }
        input, select {
            width: 100%; padding: 10px; border: 1px solid #ddd;
            border-radius: 8px; box-sizing: border-box; outline: none;
        }
        .btn-guardar {
            width: 100%; padding: 12px; background: #23a6d5;
            border: none; border-radius: 10px; color: white;
            font-weight: 700; cursor: pointer; transition: 0.3s;
        }
        .btn-guardar:hover { background: #1b8fb8; }
        .btn-cancelar {
            display: block; text-align: center; margin-top: 10px;
            text-decoration: none; color: #999; font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Editar Producto</h2>
        <form method="POST">
            <!-- Campo oculto para enviar el ID -->
            <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">

            <div class="form-group">
                <label>Nombre del Producto</label>
                <input type="text" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
            </div>

            <div class="form-group">
                <label>Categoría</label>
                <select name="categoria_id" required>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $producto['categoria_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Stock Disponible</label>
                <input type="number" name="stock" value="<?php echo $producto['stock']; ?>" required>
            </div>

            <div class="form-group">
                <label>Precio Unitario (S/.)</label>
                <input type="number" step="0.01" name="precio" value="<?php echo $producto['precio']; ?>" required>
            </div>

            <button type="submit" class="btn-guardar">Actualizar Cambios</button>
            <a href="listar_productos.php" class="btn-cancelar">Cancelar y volver</a>
        </form>
    </div>
</body>
</html>