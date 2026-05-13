<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nexus Stock - Dashboard Analítico</title>
    <!-- Importamos Chart.js desde CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; margin: 20px; }
        .container { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 45%; min-width: 300px; }
        h1 { text-align: center; color: #23a6d5; }
    </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <h1>Dashboard Analítico - Nexus Stock</h1>
    
    <div class="container">
        <!-- Gráfico 1: Niveles de Stock -->
        <div class="card">
            <canvas id="chartStock"></canvas>
        </div>

        <!-- Gráfico 2: Valor del Inventario -->
        <div class="card">
            <canvas id="chartPrecios"></canvas>
        </div>
    </div>

<script>
    fetch('api_inventario.php')
        .then(response => response.json())
        .then(res => {
            const nombres = res.data.map(p => p.nombre);
            const stocks = res.data.map(p => p.stock);
            const precios = res.data.map(p => p.precio);

            // 1. Lógica de Colores Dinámicos (Rojo si es < 5)
            const colores = stocks.map(s => s < 5 ? 'rgba(255, 99, 132, 0.8)' : 'rgba(54, 162, 235, 0.8)');
            const bordes = stocks.map(s => s < 5 ? 'rgb(255, 99, 132)' : 'rgb(54, 162, 235)');

            // 2. Gráfico de Stock (Solo una vez con la lógica de colores)
            new Chart(document.getElementById('chartStock'), {
                type: 'bar',
                data: {
                    labels: nombres,
                    datasets: [{
                        label: 'Cantidad en Stock',
                        data: stocks,
                        backgroundColor: colores,
                        borderColor: bordes,
                        borderWidth: 1
                    }]
                },
                options: { 
                    plugins: { 
                        title: { display: true, text: 'Nivel de Existencias (Rojo = Crítico)' } 
                    } 
                }
            });

            // 3. Gráfico de Precios (Pie Chart)
            new Chart(document.getElementById('chartPrecios'), {
                type: 'pie',
                data: {
                    labels: nombres,
                    datasets: [{
                        data: precios,
                        backgroundColor: ['#ff6384', '#36a2eb', '#ffce56', '#4bc0c0', '#9966ff']
                    }]
                },
                options: { 
                    plugins: { 
                        title: { display: true, text: 'Distribución de Precios (S/)' } 
                    } 
                }
            });

            // 4. Alerta visual en texto (Solo si hay stock bajo)
            const productosCriticos = res.data.filter(p => p.stock < 5);
            if (productosCriticos.length > 0) {
                let alertaHtml = '<div style="background:#ffe6e6; border:1px solid #ff4d4d; padding:15px; margin-bottom:20px; border-radius:5px; color: #cc0000;">';
                alertaHtml += '<strong>⚠️ ALERTA DE STOCK CRÍTICO:</strong> Los siguientes productos necesitan reposición inmediata: ';
                alertaHtml += productosCriticos.map(p => `${p.nombre} (Quedan: ${p.stock})`).join(', ');
                alertaHtml += '</div>';
                document.body.insertAdjacentHTML('afterbegin', alertaHtml);
            }
        });
</script>
</body>
</html>