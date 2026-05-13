<?php
include 'config/Conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $sql = "DELETE FROM public.productos WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        header("Location: listar_productos.php");
    } catch (PDOException $e) {
        die("Error al eliminar: " . $e->getMessage());
    }
}
?>