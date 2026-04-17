<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjualan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-slate-100 font-sans min-h-screen flex items-center justify-center p-6">

    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-4xl border border-slate-200">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Grafik Penjualan</h2>
                <p class="text-sm text-slate-500 mt-1">Laporan data penjualan barang berdasarkan bulan</p>
            </div>

            <select id="chartType"
                class="bg-slate-50 border border-slate-300 text-slate-700 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 outline-none cursor-pointer shadow-sm font-semibold">
                <option value="bar">Bar Chart</option>
                <option value="line">Line Chart</option>
                <option value="pie">Pie Chart</option>
                <option value="doughnut">Doughnut Chart</option>
            </select>
        </div>

        <div class="relative h-[400px] w-full flex justify-center bg-slate-50 rounded-xl p-4 border border-slate-100">
            <canvas id="penjualanChart"></canvas>
        </div>
    </div>

    <script>
        let myChart = null;

        document.addEventListener("DOMContentLoaded", async function() {
            try {
                const response = await fetch('/api/penjualan');
                const result = await response.json();

                const labels = result.data.map(item => `${item.bulan} (${item.nama_barang})`);
                const values = result.data.map(item => item.penjualan);

                const ctx = document.getElementById('penjualanChart').getContext('2d');

                const renderChart = (type) => {
                    if (myChart) {
                        myChart.destroy();
                    }

                    myChart = new Chart(ctx, {
                        type: type,
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Total Penjualan',
                                data: values,
                                backgroundColor: [
                                    'rgba(59, 130, 246, 0.7)',
                                    'rgba(239, 68, 68, 0.7)',
                                    'rgba(16, 185, 129, 0.7)',
                                    'rgba(245, 158, 11, 0.7)',
                                    'rgba(139, 92, 246, 0.7)',
                                    'rgba(236, 72, 153, 0.7)'
                                ],
                                borderColor: [
                                    'rgba(59, 130, 246, 1)',
                                    'rgba(239, 68, 68, 1)',
                                    'rgba(16, 185, 129, 1)',
                                    'rgba(245, 158, 11, 1)',
                                    'rgba(139, 92, 246, 1)',
                                    'rgba(236, 72, 153, 1)'
                                ],
                                borderWidth: 2,
                                fill: type === 'line' ? false : true,
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: type === 'pie' || type === 'doughnut',
                                    position: 'right'
                                }
                            },
                            scales: {
                                y: {
                                    display: type === 'bar' || type === 'line',
                                    beginAtZero: true,
                                    grid: {
                                        borderDash: [5, 5]
                                    }
                                },
                                x: {
                                    display: type === 'bar' || type === 'line',
                                    grid: {
                                        display: false
                                    }
                                }
                            }
                        }
                    });
                };

                renderChart('bar');

                document.getElementById('chartType').addEventListener('change', function(e) {
                    renderChart(e.target.value);
                });

            } catch (error) {
                console.error('Error fetching data:', error);
            }
        });
    </script>

</body>

</html>
