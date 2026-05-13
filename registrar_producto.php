<?php 
include 'config/Conexion.php'; 

$mensaje = "";

// 1. Obtener las categorías para el menú desplegable
try {
    $stmtCat = $pdo->query("SELECT id, nombre FROM public.categorias ORDER BY nombre ASC");
    $categorias = $stmtCat->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mensaje = "<div class='alert error'>Error al cargar categorías.</div>";
}

// 2. Procesar el formulario cuando se envía
if (isset($_POST['guardar'])) {
    $nombre = trim($_POST['nombre']);
    $stock = intval($_POST['stock']);
    $precio = floatval($_POST['precio']);
    $categoria_id = $_POST['categoria_id'];

    if (!empty($nombre) && !empty($categoria_id)) {
        try {
            $sql = "INSERT INTO public.productos (nombre, stock, precio, categoria_id) 
                    VALUES (:nom, :stk, :pre, :cat)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom' => $nombre,
                ':stk' => $stock,
                ':pre' => $precio,
                ':cat' => $categoria_id
            ]);
            $mensaje = "<div class='alert success'><b>¡Éxito!</b> Producto registrado en el inventario.</div>";
        } catch (PDOException $e) {
            $mensaje = "<div class='alert error'><b>Error:</b> " . $e->getMessage() . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Stock - Registrar Producto</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        @keyframes gradientAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            min-height: 100vh; /* Permite scroll si es necesario */
            display: flex;
            flex-direction: column; /* Menú arriba, contenedor abajo */
            justify-content: flex-start; /* Alinea al inicio */
            align-items: center;
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientAnimation 15s ease infinite;
            padding-bottom: 40px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            margin-top: 30px; /* Espacio respecto al menú */
        }

        h2 { text-align: center; color: #333; margin-bottom: 1rem; }
        label { display: block; font-size: 0.85rem; margin-bottom: 5px; color: #555; font-weight: 600; }

        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
        }

        .btn-guardar {
            width: 100%;
            padding: 12px;
            background: #23a6d5;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-guardar:hover { background: #1b8eb8; transform: translateY(-2px); }

        .alert { padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center; font-size: 0.9rem; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        .nav-links { text-align: center; margin-top: 15px; border-bottom: 1px solid #eee; padding-bottom: 15px; }
        .nav-links a { color: #23a6d5; text-decoration: none; font-size: 0.85rem; margin: 0 10px; font-weight: 600; }
        
        .btn-volver {
            display: block;
            width: fit-content;
            margin: 20px auto 0;
            background: #e73c7e;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 0.9rem;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(231, 60, 126, 0.3);
        }
        .btn-volver:hover { background: #d6336c; transform: scale(1.05); }
    </style>
</head>
<body>
    <!-- Incluimos el menú dinámico -->
    <?php include 'menu.php'; ?>

    <div class="container">
        <h2>📦 Nuevo Producto</h2>
        <?php echo $mensaje; ?>
        
        <form method="POST">
            <label>Nombre del Producto</label>
            <input type="text" name="nombre" required placeholder="Ejem: Monitor 24 pulgadas">

            <div style="display: flex; gap: 10px;">
                <div style="flex: 1;">
                    <label>Stock Inicial</label>
                    <input type="number" name="stock" value="0" min="0">
                </div>
                <div style="flex: 1;">
                    <label>Precio (S/.)</label>
                    <input type="number" step="0.01" name="precio" required placeholder="0.00">
                </div>
            </div>

            <label>Categoría</label>
            <select name="categoria_id" required>
                <option value="">-- Selecciona una --</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>">
                        <?php echo htmlspecialchars($cat['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <button type="submit" name="guardar" class="btn-guardar">Guardar Producto</button>
        </form>

        <div class="nav-links">
            <a href="registrar_categoria.php">+ Nueva Categoría</a>
            <a href="listar_categorias.php">Ver Categorías</a>
        </div>

        <!-- Botón de regreso principal -->
        <a href="index.php" class="btn-volver">← Volver al Inventario</a>
    </div>
</body>
</html>