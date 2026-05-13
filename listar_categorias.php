<?php 
include 'config/Conexion.php'; 

try {
    // Consultamos las categorías ordenadas por las más recientes
    $sql = "SELECT * FROM public.categorias ORDER BY id DESC";
    $stmt = $pdo->query($sql);
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al consultar: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Stock - Listado de Categorías</title>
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
        min-height: 100vh; /* Cambiamos height por min-height */
        display: flex;
        flex-direction: column; /* Menú arriba, tarjeta abajo */
        justify-content: flex-start; /* Empieza desde arriba, no desde el centro */
        align-items: center;
        background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
        background-size: 400% 400%;
        animation: gradientAnimation 15s ease infinite;
        padding-bottom: 40px; /* Espacio extra al final */
        }

        .container {
            background: rgba(255, 255, 255, 0.9);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 700px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 1.5rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #23a6d5;
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        .btn-regresar {
            display: inline-block;
            text-decoration: none;
            background: #e73c7e;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-regresar:hover {
            background: #ee7752;
            transform: scale(1.05);
        }

        .empty-msg {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="container">
        <h2>Categorías Registradas</h2>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Acción</th>
                </tr>
            </thead>
<tbody>
    <?php if (count($categorias) > 0): ?>
        <?php 
        // 1. Inicializamos el contador en 1 antes de empezar el ciclo
        $n = 1; 
        ?>
        <?php foreach ($categorias as $cat): ?>
        <tr>
            <!-- 2. Usamos el contador $n y lo incrementamos en cada fila -->
            <td><?php echo $n++; ?></td>
            
            <td><?php echo htmlspecialchars($cat['nombre']); ?></td>
            <td><?php echo htmlspecialchars($cat['descripcion']); ?></td>
            <td>
                <!-- IMPORTANTE: Para los enlaces seguimos usando el ID REAL ($cat['id']) -->
                <a href="editar_categoria.php?id=<?php echo $cat['id']; ?>" 
                   style="color: #23a6d5; text-decoration: none; font-weight: bold; margin-right: 15px;">
                   ✏️ Editar
                </a>
                
                <a href="eliminar_categoria.php?id=<?php echo $cat['id']; ?>" 
                   onclick="return confirm('¿Estás seguro de eliminar esta categoría?');" 
                   style="color: red; text-decoration: none; font-weight: bold;">
                   ❌ Eliminar
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4" class="empty-msg" style="text-align: center; padding: 20px;">
                No hay categorías registradas aún.
            </td>
        </tr>
    <?php endif; ?>
</tbody>
        </table>

        <div style="text-align: center;">
            <a href="registrar_categoria.php" class="btn-regresar">← Volver a Registrar</a>
        </div>
    </div>
</body>
</html>