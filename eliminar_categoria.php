<?php
include 'config/Conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM categorias WHERE id = ?");
        $stmt->execute([$id]);
        
        // Redirigir de vuelta al listado
        header("Location: listar_categorias.php?msj=Eliminado");
    } catch (PDOException $e) {
        // Si la categoría tiene productos asignados, no se podrá borrar por integridad
        echo "<script>alert('No se puede eliminar: Esta categoría está siendo usada por productos.'); window.location.href='listar_categorias.php';</script>";
    }
}
?>