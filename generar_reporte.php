<?php
// Desactivar la visualización de errores para que no ensucien el PDF
error_reporting(0);
ini_set('display_errors', 0);

require('fpdf/fpdf.php');
include 'config/Conexion.php';

class PDF extends FPDF {
    function Header() {
        // 1. Intentar cargar el logo
        $rutaLogo = 'logo.png'; // Asegúrate de que el nombre sea exacto (ojo con mayúsculas)
        
        if (file_exists($rutaLogo)) {
            $this->Image($rutaLogo, 10, 8, 30); 
        } else {
            // Esto imprimirá un aviso en el PDF si el archivo no se encuentra
            $this->SetFont('Arial', 'I', 8);
            $this->SetTextColor(200, 0, 0);
            $this->Text(10, 5, 'Error: No se encontro el archivo ' . $rutaLogo);
            $this->SetTextColor(0);
        }

        $this->SetFont('Arial', 'B', 15);
        $this->Cell(40); // Espacio para el logo
        $this->Cell(0, 15, 'NEXUS STOCK - REPORTE DE INVENTARIO', 0, 1, 'L'); // Aumentamos de 10 a 15 el alto
        
        $this->SetFont('Arial', 'I', 10);
        $this->Cell(40);
        $this->Cell(0, 10, 'Fecha: ' . date('d/m/Y'), 0, 1, 'L');
        $this->Ln(10);
        
        // Encabezados de tabla
        $this->SetFillColor(35, 166, 213);
        $this->SetTextColor(255);
        $this->SetFont('Arial', 'B', 12);
        
        $this->Cell(20, 10, 'ID', 1, 0, 'C', true);
        $this->Cell(80, 10, 'Producto', 1, 0, 'C', true);
        $this->Cell(40, 10, 'Categoria', 1, 0, 'C', true);
        $this->Cell(25, 10, 'Stock', 1, 0, 'C', true);
        $this->Cell(25, 10, 'Precio', 1, 1, 'C', true);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

try {
    $sql = "SELECT p.id, p.nombre, p.stock, p.precio, c.nombre AS categoria_nombre 
            FROM public.productos p
            INNER JOIN public.categorias c ON p.categoria_id = c.id
            ORDER BY p.id ASC";
    $stmt = $pdo->query($sql);
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $pdf = new PDF();
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetFont('Arial', '', 10);
    $pdf->SetTextColor(0);

    foreach ($productos as $row) {
        $pdf->Cell(20, 8, $row['id'], 1, 0, 'C');
        // Usamos iconv para evitar el error de utf8_decode
        $pdf->Cell(80, 8, iconv('UTF-8', 'windows-1252', $row['nombre']), 1, 0, 'L');
        $pdf->Cell(40, 8, iconv('UTF-8', 'windows-1252', $row['categoria_nombre']), 1, 0, 'C');
        $pdf->Cell(25, 8, $row['stock'], 1, 0, 'C');
        $pdf->Cell(25, 8, 'S/ ' . number_format($row['precio'], 2), 1, 1, 'R');
    }

    // Limpiar cualquier buffer de salida previo
    ob_end_clean();
    $pdf->Output('I', 'Reporte_Inventario_Nexus.pdf');

} catch (PDOException $e) {
    die("Error al generar reporte: " . $e->getMessage());
}
?>