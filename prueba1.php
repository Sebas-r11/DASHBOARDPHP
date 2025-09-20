<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Ventas Dinámico</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .dashboard {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            padding: 20px;
        }
        .chart-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .chart-full {
            grid-column: 1 / -1;
        }
        .filtros {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .filtro-grupo {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #3449beff;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #a3c9e9ff;
        }
        .resumen {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .metricas {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .metrica {
            text-align: center;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 8px;
        }
        .metrica h3 {
            margin: 0;
            font-size: 14px;
            color: #666;
        }
        .metrica p {
            margin: 5px 0 0;
            font-size: 24px;
            font-weight: bold;
            color: #99e775ff;
        }
        @media (max-width: 768px) {
            .dashboard {
                grid-template-columns: 1fr;
            }
            .metricas {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <h1>Dashboard de Ventas Dinámico</h1>
    
    <div class="filtros">
        <div class="filtro-grupo">
            <label>Fecha Inicio</label>
            <input type="date" id="fecha_inicio" value="2025-01-01">
        </div>
        <div class="filtro-grupo">
            <label>Fecha Fin</label>
            <input type="date" id="fecha_fin" value="2025-12-31">
        </div>
        <div class="filtro-grupo">
            <label>Categoría</label>
            <select id="categoria">
                <option value="">Todas las categorías</option>
                <option value="Electrónicos">Electrónicos</option>
                <option value="Ropa">Ropa</option>
                <option value="Hogar">Hogar</option>
                <option value="Deportes">Deportes</option>
                <option value="Libros">Libros</option>
            </select>
        </div>
        <div class="filtro-grupo">
            <label>Región</label>
            <select id="region">
                <option value="">Todas las regiones</option>
                <option value="Norte">Norte</option>
                <option value="Centro">Centro</option>
                <option value="Sur">Sur</option>
                <option value="Occidente">Occidente</option>
                <option value="Oriente">Oriente</option>
            </select>
        </div>
        <button onclick="aplicarFiltros()">Aplicar Filtros</button>
    </div>

    <!-- Resumen de métricas -->
    <div class="resumen">
        <div class="metricas">
            <div class="metrica">
                <h3>Total Ventas</h3>
                <p id="total-ventas">$0</p>
            </div>
            <div class="metrica">
                <h3>Transacciones</h3>
                <p id="total-transacciones">0</p>
            </div>
            <div class="metrica">
                <h3>Promedio por Venta</h3>
                <p id="promedio-venta">$0</p>
            </div>
        </div>
    </div>
    
    <div class="dashboard">
        <div class="chart-container">
            <canvas id="ventasCategoria"></canvas>
        </div>
        <div class="chart-container">
            <canvas id="ventasRegion"></canvas>
        </div>
        <div class="chart-container chart-full">
            <canvas id="tendenciaMensual"></canvas>
        </div>
    </div>

    <script>
        // Datos de ventas
        const ventasData = [
            {fecha: '2025-01-15', categoria: 'Electrónicos', region: 'Norte', venta: 12000},
            {fecha: '2025-02-17', categoria: 'Hogar', region: 'Sur', venta: 3500},
            {fecha: '2025-03-24', categoria: 'Hogar', region: 'Occidente', venta: 4500},
            {fecha: '2025-04-12', categoria: 'Hogar', region: 'Oriente', venta: 2800},
            {fecha: '2025-05-20', categoria: 'Ropa', region: 'Norte', venta: 5500},
            {fecha: '2025-06-14', categoria: 'Hogar', region: 'Centro', venta: 2200},
            {fecha: '2025-07-28', categoria: 'Deportes', region: 'Sur', venta: 1500},
            {fecha: '2025-08-27', categoria: 'Electrónicos', region: 'Occidente', venta: 5200},
            {fecha: '2025-09-15', categoria: 'Libros', region: 'Oriente', venta: 1200},
            {fecha: '2025-10-21', categoria: 'Electrónicos', region: 'Norte', venta: 5800},
            {fecha: '2025-11-18', categoria: 'Ropa', region: 'Centro', venta: 3200},
            {fecha: '2025-12-31', categoria: 'Libros', region: 'Sur', venta: 1800},
            {fecha: '2025-01-15', categoria: 'Electrónicos', region: 'Occidente', venta: 8500},
            {fecha: '2025-02-17', categoria: 'Ropa', region: 'Oriente', venta: 3200},
            {fecha: '2025-03-24', categoria: 'Electrónicos', region: 'Occidente', venta: 2900},
            {fecha: '2025-04-12', categoria: 'Electrónicos', region: 'Sur', venta: 4200},
            {fecha: '2025-05-20', categoria: 'Ropa', region: 'Norte', venta: 4100},
            {fecha: '2025-06-14', categoria: 'Deportes', region: 'Sur', venta: 4300},
            {fecha: '2025-07-28', categoria: 'Electrónicos', region: 'Centro', venta: 6700},
            {fecha: '2025-08-27', categoria: 'Electrónicos', region: 'Centro', venta: 3100},
            {fecha: '2025-09-15', categoria: 'Hogar', region: 'Sur', venta: 1200},
            {fecha: '2025-10-21', categoria: 'Hogar', region: 'Norte', venta: 2500},
            {fecha: '2025-11-18', categoria: 'Ropa', region: 'Centro', venta: 14000},
            {fecha: '2025-12-31', categoria: 'Deportes', region: 'Occidente', venta: 2900}
        ];

        let chartCategoria, chartRegion, chartTendencia;

        function filtrarDatos() {
            const fechaInicio = document.getElementById('fecha_inicio').value;
            const fechaFin = document.getElementById('fecha_fin').value;
            const categoriaFiltro = document.getElementById('categoria').value;
            const regionFiltro = document.getElementById('region').value;

            return ventasData.filter(venta => {
                const cumpleCategoria = !categoriaFiltro || venta.categoria === categoriaFiltro;
                const cumpleRegion = !regionFiltro || venta.region === regionFiltro;
                const cumpleFecha = venta.fecha >= fechaInicio && venta.fecha <= fechaFin;
                return cumpleCategoria && cumpleRegion && cumpleFecha;
            });
        }

        function procesarDatosCategoria(datos) {
            const categorias = {};
            datos.forEach(venta => {
                if (!categorias[venta.categoria]) {
                    categorias[venta.categoria] = 0;
                }
                categorias[venta.categoria] += venta.venta;
            });
            return {
                labels: Object.keys(categorias),
                values: Object.values(categorias)
            };
        }

        function procesarDatosRegion(datos) {
            const regiones = {};
            datos.forEach(venta => {
                if (!regiones[venta.region]) {
                    regiones[venta.region] = 0;
                }
                regiones[venta.region] += venta.venta;
            });

            const total = Object.values(regiones).reduce((sum, val) => sum + val, 0);
            const porcentajes = {};
            Object.keys(regiones).forEach(region => {
                porcentajes[region] = total > 0 ? Math.round((regiones[region] / total) * 100 * 10) / 10 : 0;
            });

            return {
                labels: Object.keys(porcentajes),
                values: Object.values(porcentajes)
            };
        }

        function procesarDatosMensual(datos) {
            const meses = {
                'Ene': 0, 'Feb': 0, 'Mar': 0, 'Abr': 0, 'May': 0, 'Jun': 0,
                'Jul': 0, 'Ago': 0, 'Sep': 0, 'Oct': 0, 'Nov': 0, 'Dic': 0
            };

            const nombresMeses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];

            datos.forEach(venta => {
                const fecha = new Date(venta.fecha);
                const mesIndice = fecha.getMonth();
                meses[nombresMeses[mesIndice]] += venta.venta;
            });

            return {
                labels: Object.keys(meses),
                values: Object.values(meses)
            };
        }

        function actualizarMetricas(datos) {
            const totalVentas = datos.reduce((sum, venta) => sum + venta.venta, 0);
            const totalTransacciones = datos.length;
            const promedioVenta = totalTransacciones > 0 ? totalVentas / totalTransacciones : 0;

            document.getElementById('total-ventas').textContent = '$' + totalVentas.toLocaleString();
            document.getElementById('total-transacciones').textContent = totalTransacciones.toString();
            document.getElementById('promedio-venta').textContent = '$' + Math.round(promedioVenta).toLocaleString();
        }

        function crearGraficos() {
            const datos = filtrarDatos();
            const datosCategoria = procesarDatosCategoria(datos);
            const datosRegion = procesarDatosRegion(datos);
            const datosMensual = procesarDatosMensual(datos);

            actualizarMetricas(datos);

            // Destruir gráficos existentes
            if (chartCategoria) chartCategoria.destroy();
            if (chartRegion) chartRegion.destroy();
            if (chartTendencia) chartTendencia.destroy();

            // Gráfico 1: Ventas por Categoría
            const ctxCategoria = document.getElementById('ventasCategoria').getContext('2d');
            chartCategoria = new Chart(ctxCategoria, {
                type: 'bar',
                data: {
                    labels: datosCategoria.labels,
                    datasets: [{
                        label: 'Ventas por Categoría ($)',
                        data: datosCategoria.values,
                        backgroundColor: ['#ff5353ff', '#0091f8ff', '#F9EDC0', '#29af00ff', '#ee6d8fff']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Ventas por Categoría'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '$' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });

            // Gráfico 2: Ventas por Región
            const ctxRegion = document.getElementById('ventasRegion').getContext('2d');
            chartRegion = new Chart(ctxRegion, {
                type: 'doughnut',
                data: {
                    labels: datosRegion.labels,
                    datasets: [{
                        data: datosRegion.values,
                        backgroundColor: ['#ff5353ff', '#0091f8ff', '#F9EDC0', '#29af00ff', '#ee6d8fff']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Distribución por Región (%)'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + context.parsed + '%';
                                }
                            }
                        }
                    }
                }
            });

            // Gráfico 3: Tendencia Mensual
            const ctxTendencia = document.getElementById('tendenciaMensual').getContext('2d');
            chartTendencia = new Chart(ctxTendencia, {
                type: 'line',
                data: {
                    labels: datosMensual.labels,
                    datasets: [{
                        label: 'Ventas Mensuales ($)',
                        data: datosMensual.values,
                        borderColor: '#7bf1a2ff',
                        backgroundColor: 'rgba(199, 162, 172, 0.1)',
                        fill: true,
                        tension: 0.2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Evolución de Ventas Mensuales'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '$' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }

        function aplicarFiltros() {
            crearGraficos();
        }

        // Inicializar dashboard
        document.addEventListener('DOMContentLoaded', function() {
            crearGraficos();
        });
    </script>
</body>
</html>