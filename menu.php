<nav style="
    position: relative; /* Cambiamos a relative para que empuje el contenido hacia abajo */
    width: 100%;
    display: flex;
    justify-content: center;
    padding: 20px 0;
    z-index: 1000;
">
    <div style="
        background: rgba(35, 166, 213, 0.9); /* Azul sólido para que se vea en fondos blancos */
        backdrop-filter: blur(10px);
        padding: 12px 30px;
        border-radius: 50px;
        display: flex;
        gap: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        border: 1px solid rgba(255, 255, 255, 0.2);
    ">
        <a href="index.php" style="color: white; text-decoration: none; font-weight: bold; font-size: 14px;">📦 Inventario</a>
        <a href="dashboard.php" style="color: white; text-decoration: none; font-weight: bold; font-size: 14px;">📊 Dashboard</a>
        <a href="vender.php" style="color: white; text-decoration: none; font-weight: bold; font-size: 14px;">🛒 Vender</a>
        <a href="listar_categorias.php" style="color: white; text-decoration: none; font-weight: bold; font-size: 14px;">📂 Categorías</a>
        <a href="generar_reporte.php" target="_blank" style="color: white; text-decoration: none; font-weight: bold; font-size: 14px;">📄 PDF</a>
    </div>
</nav>