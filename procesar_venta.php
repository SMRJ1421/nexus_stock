<?php
include 'config/Conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $producto_id = $_POST['producto_id'];
    $cantidad = intval($_POST['cantidad']);

    try {
        // 1. Iniciar una transacción para asegurar que los datos sean consistentes
        $pdo->beginTransaction();

        // 2. Verificar si hay stock suficiente
        $stmt = $pdo->prepare("SELECT stock FROM productos WHERE id = ?");
        $stmt->execute([$producto_id]);
        $producto = $stmt->fetch();

        if ($producto && $producto['stock'] >= $cantidad) {
            // 3. Restar el stock
            $update = $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
            $update->execute([$cantidad, $producto_id]);

            // 4. (Opcional) Registrar la venta en una tabla de ventas si la tienes
            // $insertVenta = $pdo->prepare("INSERT INTO ventas (producto_id, cantidad) VALUES (?, ?)");
            // $insertVenta->execute([$producto_id, $cantidad]);

            $pdo->commit();
            // Redirigir con éxito
            header("Location: vender.php?msj=success");
        } else {
            $pdo->rollBack();
            // Redirigir con error de stock
            header("Location: vender.php?msj=error_stock");
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Error crítico: " . $e->getMessage();
    }
} else {
    header("Location: vender.php");
}
?>