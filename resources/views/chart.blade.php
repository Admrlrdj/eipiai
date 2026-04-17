<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik Penjualan</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
        }

        .chart-container {
            width: 80%;
            margin: auto;
        }
    </style>
</head>

<body>

    <h2 style="text-align: center;">Data Penjualan Barang</h2>

    <div class="chart-container">
        <canvas id="penjualanChart"></canvas>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", async function() {
            try {
                const response = await fetch('/api/penjualan');
                const result = await response.json();

                const labels = result.data.map(item => `${item.bulan} (${item.nama_barang})`);
                const values = result.data.map(item => item.penjualan);

                const ctx = document.getElementById('penjualanChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Total Penjualan',
                            data: values,
                            backgroundColor: 'rgba(54, 162, 235, 0.5)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        });
    </script>

</body>

</html>
