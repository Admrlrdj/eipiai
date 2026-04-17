<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjualan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .chart-container {
            position: relative;
            height: 400px;
            width: 100%;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h2 class="fw-bold text-dark">Laporan Penjualan Barang</h2>
                    <span class="badge bg-primary px-3 py-2">Laravel 12 + Chart.js</span>
                </div>

                <div class="card bg-white p-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4 text-secondary">Statistik Penjualan Per Bulan</h5>

                        <div class="chart-container">
                            <canvas id="canvasPenjualan"></canvas>
                        </div>
                    </div>
                </div>

                <p class="text-center text-muted mt-4 small">
                    Data diperbarui secara otomatis dari API Laravel
                </p>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('canvasPenjualan').getContext('2d');

            // Memanggil API yang dibuat di PenjualanApiController
            axios.get('/api/penjualan/chart')
                .then(response => {
                    const res = response.data;

                    if (res.success) {
                        new Chart(ctx, {
                            type: 'bar', // Bisa diubah ke 'line' atau 'pie'
                            data: {
                                labels: res.data.labels,
                                datasets: [{
                                    label: 'Total Unit Terjual',
                                    data: res.data.values,
                                    backgroundColor: 'rgba(13, 110, 253, 0.6)', // Warna Biru Bootstrap
                                    borderColor: 'rgb(13, 110, 253)',
                                    borderWidth: 1,
                                    borderRadius: 8, // Membuat sudut batang agak bulat
                                    barThickness: 40
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: true,
                                        position: 'top'
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        grid: {
                                            display: true,
                                            color: '#f0f0f0'
                                        }
                                    },
                                    x: {
                                        grid: {
                                            display: false
                                        }
                                    }
                                }
                            }
                        });
                    }
                })
                .catch(error => {
                    console.error('Error fetching chart data:', error);
                    alert('Gagal mengambil data dari server.');
                });
        });
    </script>

</body>

</html>
