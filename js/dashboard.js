/**
 * JavaScript del Dashboard de FitZone:
 * Pide los datos a los endpoints PHP con Fetch API y dibuja los gráficos con Highcharts
 * MySQL -> PHP (json_encode) -> fetch -> Highcharts
 */

document.addEventListener('DOMContentLoaded', function () {
    const filtro = document.getElementById('filtro-dashboard');
    const mensajeError = document.getElementById('dashboard-error');

    Highcharts.setOptions({
        colors: ['#FF3D2E', '#C6FF3D', '#3DDC84', '#FF8A80'],
        chart: { backgroundColor: 'transparent', style: { fontFamily: 'Inter, Arial, sans-serif' } },
        title: { text: null },
        credits: { enabled: false },
        xAxis: {
            labels: { style: { color: '#A0A0AB' } },
            lineColor: '#2A2A35'
        },
        yAxis: {
            labels: { style: { color: '#A0A0AB' } },
            title: { style: { color: '#A0A0AB' } },
            gridLineColor: '#2A2A35'
        },
        legend: { itemStyle: { color: '#F5F5F7' } }
    });

    // Pide el JSON a un endpoint PHP
    async function cargarDatos(url) {
        const respuesta = await fetch(url);
        const datos = await respuesta.json();
        if (!respuesta.ok) {
            throw new Error(datos.error || 'Error al cargar los datos.');
        }
        return datos;
    }

    // 1. Gráfico de barras: asistencia total por clase (filtrable)
    async function dibujarClases(categoria) {
        const datos = await cargarDatos('api/asistencia_clases.php?categoria=' + encodeURIComponent(categoria));

        Highcharts.chart('grafico-clases', {
            chart: { type: 'bar' },
            xAxis: { categories: datos.map(function (fila) { return fila.nombre; }) },
            yAxis: { title: { text: '% de ocupación' }, max: 100 },
            legend: { enabled: false },
            tooltip: {
                pointFormat: '<b>{point.y}%</b> de ocupación<br>Media: {point.media} de {point.capacidad} plazas'
            },
            series: [{
                name: 'Ocupación',
                data: datos.map(function (fila) {
                    return {
                        y: Number(fila.ocupacion),
                        media: fila.media,
                        capacidad: fila.capacidad_max
                    };
                })
            }],
            accessibility: {
                description: 'Gráfico de barras con el porcentaje medio de ocupación de cada clase.'
            }
        });
    }

    // 2. Gráfico combinado lineas y barras: asistencia mensual (BD) + temperatura (API externa) (filtrable)
    async function dibujarClima(categoria) {
        // Asistencia por mes desde nuestro PHP (usa el filtro)
        const asistencia = await cargarDatos('api/asistencia_mensual.php?categoria=' + encodeURIComponent(categoria));
        if (asistencia.length === 0) {
            return;
        }

        // Rango de fechas: del primer al último mes con asistencia
        const primerMes = asistencia[0].mes;
        const ultimoMes = asistencia[asistencia.length - 1].mes;
        const partes = ultimoMes.split('-').map(Number);
        const ultimoDia = new Date(partes[0], partes[1], 0).getDate();
        const fechaInicio = primerMes + '-01';
        const fechaFin = ultimoMes + '-' + String(ultimoDia).padStart(2, '0');

        // Petición directa a la API externa Open-Meteo (coordenadas de Palma)
        const urlClima = 'https://archive-api.open-meteo.com/v1/archive' +
            '?latitude=39.57&longitude=2.65' +
            '&start_date=' + fechaInicio + '&end_date=' + fechaFin +
            '&daily=temperature_2m_mean&timezone=Europe%2FMadrid';
        const respuesta = await fetch(urlClima);
        if (!respuesta.ok) {
            throw new Error('No se pudo obtener el clima de la API externa.');
        }
        const clima = await respuesta.json();

        // La API devuelve temperaturas diarias: calculamos la media de cada mes
        const sumas = {};
        const dias = {};
        clima.daily.time.forEach(function (fecha, i) {
            const mes = fecha.substring(0, 7);
            const temperatura = clima.daily.temperature_2m_mean[i];
            if (temperatura !== null) {
                sumas[mes] = (sumas[mes] || 0) + temperatura;
                dias[mes] = (dias[mes] || 0) + 1;
            }
        });

        const temperaturas = asistencia.map(function (fila) {
            return dias[fila.mes] ? Math.round(sumas[fila.mes] / dias[fila.mes] * 10) / 10 : null;
        });

        Highcharts.chart('grafico-clima', {
            xAxis: { categories: asistencia.map(function (fila) { return fila.mes; }) },
            yAxis: [
                { title: { text: 'Asistentes' } },
                { title: { text: 'Temperatura media (°C)' }, opposite: true, gridLineWidth: 0 }
            ],
            tooltip: { shared: true },
            series: [
                {
                    type: 'column',
                    name: 'Asistentes',
                    yAxis: 0,
                    data: asistencia.map(function (fila) { return Number(fila.total); })
                },
                {
                    type: 'spline',
                    name: 'Temperatura media (°C)',
                    yAxis: 1,
                    color: '#C6FF3D',
                    data: temperaturas,
                    tooltip: { valueSuffix: ' °C' }
                }
            ],
            accessibility: {
                description: 'Gráfico combinado con la asistencia mensual a clases en columnas y la temperatura media mensual de Palma en línea.'
            }
        });
    }

    // 3. Gráfico circular y tabla: socios e ingresos por plan 
    async function dibujarPlanes() {
        const datos = await cargarDatos('api/socios_planes.php');

        Highcharts.chart('grafico-planes', {
            chart: { type: 'pie' },
            tooltip: { pointFormat: '<b>{point.y}</b> socios ({point.percentage:.1f}%)' },
            plotOptions: {
                pie: {
                    borderColor: '#15151C',
                    dataLabels: { enabled: true, format: '{point.name}: {point.y}', style: { color: '#F5F5F7' } }
                }
            },
            series: [{
                name: 'Socios',
                data: datos.map(function (fila) {
                    return { name: fila.nombre, y: Number(fila.socios) };
                })
            }],
            accessibility: {
                description: 'Gráfico circular con el número de socios de cada plan.'
            }
        });

        // Tabla de ingresos
        const cuerpoTabla = document.getElementById('tabla-planes');
        cuerpoTabla.innerHTML = '';
        datos.forEach(function (fila) {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + fila.nombre + '</td>' +
                '<td>' + Number(fila.precio_mensual).toFixed(2) + ' €</td>' +
                '<td>' + fila.socios + '</td>' +
                '<td>' + Number(fila.ingresos).toFixed(2) + ' €</td>';
            cuerpoTabla.appendChild(tr);
        });
    }

    // Carga inicial de todos los gráficos
    async function cargarDashboard() {
        mensajeError.textContent = '';
        try {
            await Promise.all([
                dibujarClases(filtro.value),
                dibujarPlanes(),
                dibujarClima(filtro.value)
            ]);
        } catch (error) {
            mensajeError.textContent = error.message;
        }
    }

    // Al cambiar el filtro se vuelve a pedir y redibujar lo filtrable
    filtro.addEventListener('change', async function () {
        mensajeError.textContent = '';
        try {
            await Promise.all([
                dibujarClases(filtro.value),
                dibujarClima(filtro.value)
            ]);
        } catch (error) {
            mensajeError.textContent = error.message;
        }
    });

    cargarDashboard();
});
