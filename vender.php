<?php include 'menu.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nexus Stock - Realizar Venta</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f4f7f6; }
        .form-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 400px; margin: auto; }
        select, input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #23a6d5; border: none; color: white; font-weight: bold; cursor: pointer; border-radius: 4px; transition: 0.3s; }
        button:hover { background: #e73c7e; }
        .alert { padding: 10px; border-radius: 4px; margin-bottom: 15px; text-align: center; font-size: 0.9rem; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Registrar Venta</h2>

        <!-- Manejo de mensajes de respuesta -->
        <?php if (isset($_GET['msj'])): ?>
            <?php if ($_GET['msj'] == 'success'): ?>
                <div class="alert success"><b>¡Éxito!</b> Venta procesada y stock actualizado.</div>
            <?php elseif ($_GET['msj'] == 'error_stock'): ?>
                <div class="alert error"><b>Error:</b> No hay stock suficiente para esta venta.</div>
            <?php endif; ?>
        <?php endif; ?>

        <form action="procesar_venta.php" method="POST">
            <label>Producto:</label>
            <!-- Cambiamos name a 'producto_id' para que coincida con procesar_venta.php -->
            <select name="producto_id" required>
                <?php
                include 'config/Conexion.php';
                try {
                    $stmt = $pdo->query("SELECT id, nombre, stock FROM productos WHERE stock > 0 ORDER BY nombre ASC");
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<option value='{$row['id']}'>{$row['nombre']} (Stock: {$row['stock']})</option>";
                    }
                } catch (PDOException $e) {
                    echo "<option disabled>Error al cargar productos</option>";
                }
                ?>
            </select>
            
            <label>Cantidad:</label>
            <input type="number" name="cantidad" min="1" value="1" required>
            
            <button type="submit">Confirmar Venta</button>
        </form>
        <div style="text-align: center; margin-top: 20px;">
    <a href="index.php" style="text-decoration: none; color: #e73c7e; font-weight: bold; font-size: 0.9rem;">
        ← Volver al Panel Principal
    </a>
</div>
    </div>
    <script>
document.querySelector('form').onsubmit = function(e) {
    const select = document.querySelector('select[name="producto_id"]');
    const cantidad = document.querySelector('input[name="cantidad"]').value;
    
    // Extraer el número de stock del texto del option usando Regex
    const textoOption = select.options[select.selectedIndex].text;
    const stockDisponible = parseInt(textoOption.match(/Stock: (\d+)/)[1]);

    if (parseInt(cantidad) > stockDisponible) {
        alert("No puedes vender más de lo que hay en stock (" + stockDisponible + ")");
        e.preventDefault(); // Cancela el envío
    }
};
</script>
</body>
</html>