<!DOCTYPE html>
<html>

<head>
  <title>Redis Cache Benchmark</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      max-width: 1200px;
      margin: 50px auto;
      padding: 20px;
    }

    .container {
      background: #f5f5f5;
      padding: 30px;
      border-radius: 10px;
    }

    button {
      background: #4CAF50;
      color: white;
      padding: 15px 30px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      margin: 10px;
    }

    button:hover {
      background: #45a049;
    }

    .results {
      margin-top: 30px;
      background: white;
      padding: 20px;
      border-radius: 5px;
    }

    .metric {
      display: inline-block;
      margin: 10px 20px;
      padding: 15px;
      background: #e3f2fd;
      border-radius: 5px;
    }

    .metric.fast {
      background: #c8e6c9;
    }

    .metric.slow {
      background: #ffcdd2;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>🚀 Redis Cache Benchmark Dashboard</h1>

    <div>
      <button onclick="runBenchmark()">Run Benchmark</button>
      <button onclick="clearCache()">Clear Cache</button>
    </div>

    <div id="results" class="results" style="display:none;">
      <h2>Results:</h2>
      <div id="metrics"></div>
      <canvas id="chart" width="400" height="200"></canvas>
    </div>
  </div>

  <script>
    let chart = null;

    async function runBenchmark() {
      const response = await fetch('/benchmark/compare');
      const data = await response.json();

      document.getElementById('results').style.display = 'block';

      const metrics = data.benchmark_results;
      const metricsDiv = document.getElementById('metrics');

      metricsDiv.innerHTML = `
                <div class="metric slow">
                    <strong>Without Cache:</strong><br>
                    ${metrics.without_cache.execution_time}
                </div>
                <div class="metric">
                    <strong>With Cache (1st):</strong><br>
                    ${metrics.with_cache_first_call.execution_time}
                </div>
                <div class="metric fast">
                    <strong>With Cache (2nd):</strong><br>
                    ${metrics.with_cache_second_call.execution_time}
                </div>
                <div class="metric">
                    <strong>Improvement:</strong><br>
                    ${metrics.performance_improvement}
                </div>
            `;

      // Update chart
      if (chart) chart.destroy();

      const ctx = document.getElementById('chart').getContext('2d');
      chart = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: ['Without Cache', 'With Cache (1st call)', 'With Cache (2nd call)'],
          datasets: [{
            label: 'Execution Time (ms)',
            data: [
              parseFloat(metrics.without_cache.execution_time),
              parseFloat(metrics.with_cache_first_call.execution_time),
              parseFloat(metrics.with_cache_second_call.execution_time)
            ],
            backgroundColor: [
              'rgba(255, 99, 132, 0.7)',
              'rgba(255, 206, 86, 0.7)',
              'rgba(75, 192, 192, 0.7)'
            ]
          }]
        },
        options: {
          responsive: true,
          scales: {
            y: {
              beginAtZero: true,
              title: {
                display: true,
                text: 'Time (milliseconds)'
              }
            }
          }
        }
      });
    }

    async function clearCache() {
      await fetch('/benchmark/clear-cache', {
        method: 'POST'
      });
      alert('Cache cleared!');
    }
  </script>
</body>

</html>
