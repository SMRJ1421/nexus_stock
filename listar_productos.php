<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'config/Conexion.php'; 

try {
    $sql = "SELECT p.id, p.nombre, p.stock, p.precio, c.nombre AS categoria_nombre 
            FROM public.productos p
            INNER JOIN public.categorias c ON p.categoria_id = c.id
            ORDER BY p.id DESC";
            
    $stmt = $pdo->query($sql);
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error en la consulta: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Stock - Inventario</title>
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
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientAnimation 15s ease infinite;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 1000px;
            backdrop-filter: blur(10px);
        }

        h2 { text-align: center; color: #333; margin-top: 0; }

        #buscador {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 2px solid #eee;
            margin-bottom: 20px;
            font-size: 1rem;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }

        #buscador:focus { border-color: #23a6d5; box-shadow: 0 0 8px rgba(35,166,213,0.3); }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #23a6d5; color: white; }

        .badge-categoria {
            background: #e73c7e;
            color: white;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .precio { font-weight: 600; color: #2ecc71; }

        .btn-accion {
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 6px;
            color: white;
            font-size: 0.9rem;
            margin-right: 5px;
        }
        
        .btn-nav {
            text-decoration: none;
            background: #333;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            transition: 0.3s;
        }
        .btn-nav:hover { opacity: 0.8; transform: translateY(-2px); }
    </style>
</head>
<body>

    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <a href="index.php" class="btn-nav" style="background: #666;">🏠 Inicio</a>
            <h2 style="margin: 0;">Inventario Nexus Stock</h2>
            <div style="width: 80px;"></div>
        </div>

        <input type="text" id="buscador" placeholder="🔍 Buscar por nombre de producto...">
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Stock</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tabla-productos">
                <?php foreach ($productos as $prod): ?>
                <tr>
                    <td><?php echo $prod['id']; ?></td>
                    <td class="nombre-prod"><?php echo htmlspecialchars($prod['nombre']); ?></td>
                    <td><span class="badge-categoria"><?php echo htmlspecialchars($prod['categoria_nombre']); ?></span></td>
                    <td>
                        <?php 
                            // Corrección: Usamos $prod y aplicamos el estilo dinámico
                            $estiloStock = ($prod['stock'] < 5) ? 'color: #ff4d4d; font-weight: bold; background: #ffe6e6; padding: 4px 8px; border-radius: 5px;' : ''; 
                        ?>
                        <span style="<?php echo $estiloStock; ?>">
                            <?php echo $prod['stock']; ?> uds.
                        </span>
                    </td>
                    <td class="precio">S/. <?php echo number_format($prod['precio'], 2); ?></td>
                    <td>
                        <a href="editar_producto.php?id=<?php echo $prod['id']; ?>" class="btn-accion" style="background: #f39c12;" title="Editar">✏️</a>
                        <a href="eliminar_producto.php?id=<?php echo $prod['id']; ?>" class="btn-accion" style="background: #e74c3c;" title="Eliminar" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="text-align: center; display: flex; justify-content: center; gap: 10px;">
            <a href="registrar_producto.php" class="btn-nav" style="background: #23a6d5;">+ Nuevo Producto</a>
            <a href="generar_reporte.php" class="btn-nav" style="background: #e73c7e;">📄 Exportar PDF</a>
        </div>
    </div>

    <script>
        document.getElementById('buscador').addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let filas = document.querySelectorAll('#tabla-productos tr');

            filas.forEach(fila => {
                let nombre = fila.querySelector('.nombre-prod').textContent.toLowerCase();
                if (nombre.includes(filtro)) {
                    fila.style.display = '';
                } else {
                    fila.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>