<?php
// 1. Cabeceras obligatorias para una API
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *"); // Permite que otras apps se conecten

include 'config/Conexion.php'; 

try {
    // 2. Consulta de datos
    $sql = "SELECT p.id, p.nombre, p.stock, p.precio, c.nombre AS categoria_nombre 
            FROM public.productos p
            INNER JOIN public.categorias c ON p.categoria_id = c.id
            ORDER BY p.id DESC";
            
    $stmt = $pdo->query($sql);
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Estructura de respuesta profesional
    $respuesta = [
        "status" => "success",
        "timestamp" => date("Y-m-d H:i:s"),
        "total_items" => count($productos),
        "data" => $productos
    ];

    // 4. Transformación a formato JSON
    echo json_encode($respuesta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    // Respuesta en caso de error
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Error en el servidor: " . $e->getMessage()
    ]);
}
?>