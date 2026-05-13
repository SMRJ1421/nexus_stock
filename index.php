<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'config/Conexion.php'; 

// Consultas para los contadores
try {
    // Contar total de productos
    $stmtProd = $pdo->query("SELECT COUNT(*) FROM public.productos");
    $totalProductos = $stmtProd->fetchColumn();

    // Contar total de categorías
    $stmtCat = $pdo->query("SELECT COUNT(*) FROM public.categorias");
    $totalCategorias = $stmtCat->fetchColumn();

    // Contar productos con stock bajo (menor a 5)
    $stmtBajo = $pdo->query("SELECT COUNT(*) FROM public.productos WHERE stock < 5");
    $stockBajo = $stmtBajo->fetchColumn();
} catch (PDOException $e) {
    $totalProductos = 0;
    $totalCategorias = 0;

    $stockBajo = 0;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Stock - Panel Principal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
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
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientAnimation 15s ease infinite;
            padding: 20px;
        }

        .header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
            text-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .header h1 { font-size: 3rem; margin: 0; font-weight: 700; }
        .header p { font-size: 1.1rem; opacity: 0.9; }

        /* Sección de Estadísticas Rápidas */
        .stats-container {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            width: 100%;
            max-width: 900px;
        }

        .stat-card {
            flex: 1;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            padding: 15px;
            border-radius: 15px;
            text-align: center;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .stat-card h4 { margin: 0; font-size: 0.8rem; text-transform: uppercase; opacity: 0.8; }
        .stat-card span { font-size: 2rem; font-weight: 700; }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            width: 100%;
            max-width: 900px;
        }

        .card {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .card:hover {
            transform: translateY(-10px);
            background: white;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .card h3 { margin: 10px 0; font-size: 1.4rem; color: #e73c7e; }
        .card p { font-size: 0.9rem; color: #666; }

        .footer {
            margin-top: 50px;
            color: white;
            font-size: 0.8rem;
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="header">
    <h1>NEXUS STOCK</h1>
    <p>Sistema de Control de Inventario</p>
    <!-- Botón de salida elegante -->
    <a href="logout.php" style="display: inline-block; margin-top: 15px; padding: 8px 20px; background: rgba(255,255,255,0.2); color: white; text-decoration: none; border-radius: 20px; font-weight: 600; border: 1px solid rgba(255,255,255,0.4);">🚪 Cerrar Sesión</a>
    </div>

    <!-- Estadísticas dinámicas -->
    <div class="stats-container">
        <div class="stat-card">
            <h4>Total Productos</h4>
            <span><?php echo $totalProductos; ?></span>
        </div>
        <div class="stat-card">
            <h4>Categorías Activas</h4>
            <span><?php echo $totalCategorias; ?></span>
        </div>
        <div class="stat-card" style="background: rgba(231, 60, 126, 0.4); border: 1px solid #ff4d4d;">
        <h4>Stock Crítico (< 5)</h4>
        <span><?php echo $stockBajo; ?></span>
        </div>
    </div>

    <div class="menu-grid">
        <a href="listar_productos.php" class="card">
            <h3>📦 Ver Inventario</h3>
            <p>Gestiona los <?php echo $totalProductos; ?> productos actuales.</p>
        </a>

        <a href="registrar_producto.php" class="card">
            <h3>➕ Nuevo Producto</h3>
            <p>Aumenta el stock de componentes.</p>
        </a>

        <a href="registrar_categoria.php" class="card">
            <h3>📂 Categorías</h3>
            <p>Organiza tus productos en <?php echo $totalCategorias; ?> áreas.</p>
        </a>
    </div>

    <div class="footer">
        Desarrollado por Rafael Jeyson Seguil Martinez
    </div>
    
</body>
</html>