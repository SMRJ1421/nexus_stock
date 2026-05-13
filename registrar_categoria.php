<?php 
include 'config/Conexion.php'; 

$mensaje = "";

if (isset($_POST['guardar'])) {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);

    if (!empty($nombre)) {
        try {
            $sql = "INSERT INTO public.categorias (nombre, descripcion) VALUES (:nombre, :descripcion)";
            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute([':nombre' => $nombre, ':descripcion' => $descripcion])) {
                $mensaje = "<div class='alert success'><b>¡Éxito!</b> Categoría registrada.</div>";
            }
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
    <title>Nexus Stock - Registrar Categoría</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* Animación del fondo */
        @keyframes gradientAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            /* Fondo animado con degradado de 3 colores */
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientAnimation 15s ease infinite;
        }

        .container {
            background: rgba(255, 255, 255, 0.9);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
            backdrop-filter: blur(10px); /* Efecto de vidrio esmerilado */
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        label {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            color: #555;
            font-weight: 600;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-sizing: border-box;
            font-family: inherit;
            background: rgba(255, 255, 255, 0.8);
        }

        button {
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

        button:hover {
            background: #e73c7e;
            transform: scale(1.02);
        }

        .actions {
            text-align: center;
            margin-top: 20px;
        }

        .actions a {
            color: #666;
            text-decoration: none;
            font-size: 0.85rem;
        }

        .alert {
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
            font-size: 0.9rem;
        }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="container">
        <h2>Nexus Stock</h2>
        <?php echo $mensaje; ?>
        <form method="POST">
            <label>Nombre de la Categoría</label>
            <input type="text" name="nombre" required placeholder="Ejem: Hardware">
            
            <label>Descripción</label>
            <textarea name="descripcion" rows="3" placeholder="Opcional..."></textarea>
            
            <button type="submit" name="guardar">Registrar</button>
        </form>
        <div class="actions">
            <a href="listar_categorias.php">Ver Listado →</a>
        </div>
    </div>
</body>
</html>