@extends('Layout/template')

@section('title', 'Dashboard de Monitoreo | BD_INVERNADERO')

@section('estilos')
<style>
  /* Reset y Variables */
  :root {
    --color-primary: #4a5d3f;
    --color-secondary: #5a7c65;
    --color-accent: #d4a574;
    --color-bg: #f5f7fa;
    --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
    --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.12);
    --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.15);
  }

  body {
    background: #fefae091;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
  }

  .dashboard-container {
    background: #fefae0a0;
    min-height: 100vh;
    padding: 0 1rem 1rem 1rem;
  }

  /* Header Mejorado */
  .dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    background: white;
    padding: 1.5rem 2rem;
    border-radius: 16px;
    border-top: 6px solid #606C38;
    box-shadow: var(--shadow-sm);
  }

  .dashboard-title {
    font-size: 1.875rem;
    font-weight: 700;
    color: #1f2937;
    margin: 0;
  }

  .date-badge {
    background: linear-gradient(135deg, #d4a574 0%, #c48d5a 100%);
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: var(--shadow-sm);
  }

  /* Cards de Estadísticas */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.5rem;
    margin-bottom: 2rem;
  }

  .stat-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: var(--shadow-sm);
  }

  .stat-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
  }

  .stat-card.green { 
    background: linear-gradient(135deg, #5a7c65 0%, #4a6b56 100%); 
    color: white;
  }
  .stat-card.teal { 
    background: linear-gradient(135deg, #283618 0%, #283618 100%); 
    color: white;
  }
  .stat-card.amber { 
    background: linear-gradient(135deg, #d4a574 0%, #c48d5a 100%); 
    color: white;
  }
  .stat-card.orange { 
    background: linear-gradient(135deg, #c87d5a 0%, #b86d4a 100%); 
    color: white;
  }

  .stat-number {
    font-size: 3rem;
    font-weight: 800;
    margin: 1rem 0 0.5rem 0;
    color: white;
  }

  .stat-label {
    font-size: 0.875rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    opacity: 0.95;
  }

  .stat-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: white;
    font-weight: 600;
    text-decoration: none;
    margin-top: 1rem;
    font-size: 0.875rem;
    transition: all 0.2s;
    opacity: 0.9;
  }

  .stat-link:hover {
    gap: 0.75rem;
    opacity: 1;
  }

  /* Grid de Monitoreo */
  .monitoring-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 2rem;
  }

  /* Tarjetas de Sensores */
  .sensor-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: var(--shadow-md);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
  }

  .sensor-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
  }

  .sensor-header {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid #f3f4f6;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .sensor-title {
    font-size: 1.125rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin: 0;
  }

  .sensor-title.temp { color: #dc2626; }
  .sensor-title.hum { color: #2563eb; }

  .sensor-body {
    padding: 1.5rem;
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .value-display {
    text-align: center;
    margin-bottom: 1rem;
  }

  .value-number {
    font-size: 2.5rem;
    font-weight: 800;
    margin: 0;
    line-height: 1;
  }

  .value-number.temp { color: #dc2626; }
  .value-number.hum { color: #2563eb; }

  .value-time {
    font-size: 0.75rem;
    color: #9ca3af;
    margin-top: 0.5rem;
  }

  .chart-container {
    height: 160px;
    margin-bottom: 1rem;
    flex-shrink: 0;
  }

  /* Análisis Inteligente dentro de las cards */
  .analysis-box {
    background: #fefce8;
    border-left: 6px solid #92400e;
    border-radius: 8px;
    padding: 1rem;
    margin-top: auto;
  }

  .analysis-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.75rem;
  }

  .analysis-icon {
    font-size: 1.25rem;
  }

  .analysis-title {
    font-size: 1.25rem
    font-weight: 700;
    color: #4a5d3f;
    margin: 0;
  }

  .analysis-content {
    font-size: 1rem;
    line-height: 1.4;
    margin-bottom: 0.5rem;
  }

  .analysis-risk {
    font-weight: 600;
    color: #92400e;
  }

  .analysis-status {
    display: inline-block;
    background: #fcfcfcff;
    color: #92400e;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 1rem;
    font-weight: 600;
    margin: 0.5rem 0;
  }

  .analysis-recommendation {
    background: #606C38;
    color: #ffffffff;
    padding: 0.75rem;
    border-radius: 6px;
    margin-top: 0.5rem;
    font-size: 1rem;
    line-height: 1.4;
  }

  .recommendation-label {
    font-weight: 700;
    margin-right: 0.25rem;
  }

  /* Cámara */
  .camera-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: var(--shadow-md);
  }

  .camera-header {
    background: linear-gradient(135deg, #4a5d3f 0%, #5a7c65 100%);
    padding: 1.25rem 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .camera-title {
    color: white;
    font-size: 1.125rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .refresh-button {
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.875rem;
  }

  .refresh-button:hover {
    background: rgba(255,255,255,0.3);
  }

  .camera-container {
    background: #1f2937;
    padding: 1rem;
    position: relative;
  }

  .camera-image {
    width: 100%;
    height: 280px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #374151;
  }

  .status-badge {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    background: #10b981;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: var(--shadow-md);
  }

  .status-indicator {
    width: 8px;
    height: 8px;
    background: white;
    border-radius: 50%;
    animation: pulse 2s infinite;
  }

  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
  }

  /* Sección de Visión Artificial */
  .vision-section {
    background: #dcfce7;
    border-left: 3px solid #10b981;
    border-radius: 8px;
    padding: 1rem;
    margin-top: 1rem;
  }

  .vision-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.75rem;
  }

  .vision-title {
    font-size: 0.875rem;
    font-weight: 700;
    color: #166534;
    margin: 0;
  }

  .vision-content {
    font-size: 0.8rem;
    color: #166534;
    line-height: 1.4;
  }

  .vision-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin: 0.25rem 0;
  }

  .vision-check {
    color: #10b981;
    font-weight: 700;
  }

  .vision-alert {
    color: #dc2626;
    font-weight: 700;
  }

  .prediction-box {
    background: white;
    padding: 0.75rem;
    border-radius: 6px;
    margin-top: 0.75rem;
    font-size: 0.8rem;
    font-weight: 600;
    color: #374151;
  }

  /* Responsive */
  @media (max-width: 1400px) {
    .stats-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 1200px) {
    .monitoring-grid {
      grid-template-columns: 1fr 1fr;
    }
  }

  @media (max-width: 768px) {
    .dashboard-container {
      padding: 1rem;
    }

    .dashboard-header {
      flex-direction: column;
      gap: 1rem;
      text-align: center;
    }

    .stats-grid {
      grid-template-columns: 1fr;
    }

    .monitoring-grid {
      grid-template-columns: 1fr;
    }

    .stat-number,
    .value-number {
      font-size: 2.5rem;
    }
  }
</style>

<head>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
@endsection

@section('contenido')
<main class="dashboard-container">
  <div style="max-width: 100%; padding: 0 1rem;">
    
    <!-- Header -->
    <div class="dashboard-header">
      <h1 class="dashboard-title">Dashboard de Monitoreo</h1>
      <div class="date-badge">
        <i class="fas fa-calendar-alt"></i>
        <span id="currentDate">Martes, 02 Diciembre 2025</span>
      </div>
    </div>

    <!-- Estadísticas -->
    <div class="stats-grid">
      <div class="stat-card green">
        <div class="stat-label">INVERNADEROS ACTIVOS</div>
        <div class="stat-number">{{ $conteo_invernadero }}</div>
        <a href="{{ url('invernadero') }}" class="stat-link">
          Ver detalles <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <div class="stat-card teal">
        <div class="stat-label">CAMAS DE CULTIVO</div>
        <div class="stat-number">{{ $conteo_cama }}</div>
        <a href="{{ url('cama') }}" class="stat-link">
          Ver detalles <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <div class="stat-card amber">
        <div class="stat-label">CULTIVOS MONITOREADOS</div>
        <div class="stat-number">{{ $conteo_cultivo }}</div>
        <a href="{{ url('cultivo') }}" class="stat-link">
          Ver detalles <i class="fas fa-arrow-right"></i>
        </a>
      </div>

      <div class="stat-card orange">
        <div class="stat-label">SENSORES IOT CONECTADOS</div>
        <div class="stat-number">{{ $conteo_sensor }}</div>
        <a href="{{ url('sensor') }}" class="stat-link">
          Ver detalles <i class="fas fa-arrow-right"></i>
        </a>
      </div>
    </div>

    <!-- Grid de Monitoreo -->
    <div class="monitoring-grid">
      
      <!-- Tarjeta de Temperatura -->
      <div class="sensor-card">
        <div class="sensor-header">
          <h2 class="sensor-title temp">
            🌡️ Temperatura
          </h2>
        </div>
        <div class="sensor-body">
          <div class="value-display">
            <p id="temperature" class="value-number temp">-- °C</p>
            <p id="temp-time" class="value-time">Actualizando...</p>
          </div>
          <div class="chart-container">
            <canvas id="tempChart"></canvas>
          </div>

          <!-- Análisis Inteligente de Temperatura -->
          <div class="analysis-box" id="tempAnalysis" style="display: none;">
            <div class="analysis-header">
              <span class="analysis-icon">📊</span>
              <h3 class="analysis-title">Análisis Inteligente</h3>
            </div>
            <div class="analysis-content" id="tempAnalysisContent">
            </div>
          </div>
        </div>
      </div>

      <!-- Tarjeta de Humedad -->
      <div class="sensor-card">
        <div class="sensor-header">
          <h2 class="sensor-title hum">
            💧 Humedad
          </h2>
        </div>
        <div class="sensor-body">
          <div class="value-display">
            <p id="humidity" class="value-number hum">-- %</p>
            <p id="hum-time" class="value-time">Actualizando...</p>
          </div>
          <div class="chart-container">
            <canvas id="humChart"></canvas>
          </div>

          <!-- Análisis Inteligente de Humedad -->
          <div class="analysis-box" id="humAnalysis" style="display: none;">
            <div class="analysis-header">
              <span class="analysis-icon">📊</span>
              <h3 class="analysis-title">Análisis Inteligente</h3>
            </div>
            <div class="analysis-content" id="humAnalysisContent">
            </div>
          </div>
        </div>
      </div>

      <!-- Tarjeta de Cámara -->
      <div class="camera-card">
        <div class="camera-header">
          <h2 class="camera-title">
            <i class="fas fa-video"></i> Cámara ESP32-CAM
          </h2>
          <button onclick="recargarCamara()" class="refresh-button">
            <i class="fas fa-sync-alt"></i>
          </button>
        </div>
        <div class="camera-container">
          <img id="streamCam" src="http://192.168.0.13/stream" alt="Cámara ESP32-CAM" class="camera-image">
          <div class="status-badge">
            <span class="status-indicator"></span>
            En línea
          </div>
        </div>

      
      </div>

    </div>

  </div>
</main>

<script>
// Función para recargar cámara
function recargarCamara() {
  const img = document.getElementById('streamCam');
  img.src = img.src.split('?')[0] + '?' + new Date().getTime();
}

// Análisis de IA
function analisisIA() {
fetch("https://tudominio.com/api/ia/analisis")
    .then(res => res.json())
    .then(data => {
      if (!data.success) {
        alert("Error en el análisis de IA");
        return;
      }

      let a = data.analysis;

      // Actualizar análisis de temperatura
      document.getElementById("tempAnalysisContent").innerHTML = `
        <p class="analysis-risk">Riesgo: <strong>${a.temp.riesgo}</strong></p>
        <p>${a.temp.mensaje}</p>
        <div class="analysis-status">Estado: ${a.temp.estado}</div>
        <div class="analysis-recommendation">
          <span class="recommendation-label">💡 Recomendación:</span> ${a.temp.recomendacion}
        </div>
      `;
      document.getElementById("tempAnalysis").style.display = "block";

      // Actualizar análisis de humedad
      document.getElementById("humAnalysisContent").innerHTML = `
        <p class="analysis-risk">Riesgo: <strong>${a.hum.riesgo}</strong></p>
        <p>${a.hum.mensaje}</p>
        <div class="analysis-status">Estado: ${a.hum.estado}</div>
        <div class="analysis-recommendation">
          <span class="recommendation-label">💡 Recomendación:</span> ${a.hum.recomendacion}
        </div>
      `;
      document.getElementById("humAnalysis").style.display = "block";
    })
    .catch(err => {
      console.error(err);
      alert("No se pudo conectar con la IA");
    });
}

// Configuración de gráficos
const tempData = {
  labels: [],
  datasets: [{
    label: 'Temperatura (°C)',
    data: [],
    borderColor: '#f03b23ff',
    backgroundColor: 'rgba(229, 88, 88, 0.48)',
    borderWidth: 2,
    tension: 0.3,
    pointRadius: 0,
    fill: true,
  }]
};

const humData = {
  labels: [],
  datasets: [{
    label: 'Humedad (%)',
    data: [],
    borderColor: '#2d8df3ff',
    backgroundColor: 'rgba(47, 121, 138, 0.52)',
    borderWidth: 2,
    tension: 0.3,
    pointRadius: 0,
    fill: true,
  }]
};

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { display: false },
    tooltip: {
      enabled: true,
      mode: 'index',
      intersect: false
    }
  },
  scales: {
    x: {
      grid: { display: false, drawBorder: false },
      ticks: { display: false }
    },
    y: {
      beginAtZero: false,
      grid: { color: 'rgba(0,0,0,0.05)', drawBorder: false },
      ticks: { 
        color: '#6b7280', 
        padding: 10
      }
    }
  },
  interaction: {
    mode: 'nearest',
    axis: 'x',
    intersect: false
  },
  elements: {
    line: {
      borderCapStyle: 'round',
      borderJoinStyle: 'round',
      cubicInterpolationMode: 'monotone'
    },
    point: {
      radius: 0
    }
  }
};

const tempChart = new Chart(document.getElementById('tempChart'), {
  type: 'line',
  data: tempData,
  options: chartOptions
});

const humChart = new Chart(document.getElementById('humChart'), {
  type: 'line',
  data: humData,
  options: chartOptions
});

// Formatear fecha
function formatDateTime(dateString) {
  const date = new Date(dateString);
  return date.toLocaleString();
}

// Obtener datos del sensor
async function fetchLatestReading() {
  try {
    const response = await fetch('api/dht11/latest');
    const result = await response.json();

    if (result.success && result.data) {
      const temperature = result.data.temperature;
      const humidity = result.data.humidity;
      const tempTime = result.data.reading_timete;
      const humTime = result.data.reading_timehu;

      document.getElementById('temperature').textContent = `${temperature} °C`;
      document.getElementById('humidity').textContent = `${humidity} %`;
      document.getElementById('temp-time').textContent = `Actualizado: ${formatDateTime(tempTime)}`;
      document.getElementById('hum-time').textContent = `Actualizado: ${formatDateTime(humTime)}`;

      const maxLength = 20;

      if (tempData.datasets[0].data.length > 0) {
        tempData.labels.unshift(formatDateTime(tempTime));
        tempData.datasets[0].data.unshift(temperature);
        humData.labels.unshift(formatDateTime(humTime));
        humData.datasets[0].data.unshift(humidity);

        if (tempData.labels.length > maxLength) {
          tempData.labels.splice(maxLength - 1, 1);
          tempData.datasets[0].data.splice(maxLength - 1, 1);
        }
        if (humData.labels.length > maxLength) {
          humData.labels.splice(maxLength - 1, 1);
          humData.datasets[0].data.splice(maxLength - 1, 1);
        }
      } else {
        tempData.labels.push(formatDateTime(tempTime));
        tempData.datasets[0].data.push(temperature);
        humData.labels.push(formatDateTime(humTime));
        humData.datasets[0].data.push(humidity);
      }

      tempChart.update();
      humChart.update();
    }
  } catch (error) {
    console.error('Error al obtener datos:', error);
  }
}

// Actualizar fecha actual
function updateDate() {
  const now = new Date();
  const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
  const dateString = now.toLocaleDateString('es-MX', options);
  document.getElementById('currentDate').textContent = dateString.charAt(0).toUpperCase() + dateString.slice(1);
}

// Inicializar
fetchLatestReading();
setInterval(fetchLatestReading, 5000);
updateDate();

// Cargar análisis de IA automáticamente al cargar la página
setTimeout(analisisIA, 2000);
</script>

@endsection

@section('apis')
<script src="https://cdnjs.cloudflare.com/ajax/libs/mqtt/4.3.7/mqtt.min.js"></script>
<x-notify::notify />
@notifyJs
@endsection