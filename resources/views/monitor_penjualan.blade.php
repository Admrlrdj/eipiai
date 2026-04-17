<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Monitor Penjualan Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0 fw-bold">Grafik Penjualan Barang</h5>
                    </div>
                    <div class="col-md-4 ms-auto">
                        <select id="filterBarang" class="form-select">
                            <option value="Semua">Semua Jenis Barang</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div style="height: 400px;">
                    <canvas id="chartProduk"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        let myChart;
        const ctx = document.getElementById('chartProduk').getContext('2d');
        const selectBarang = document.getElementById('filterBarang');

        // 1. Muat daftar barang untuk dropdown
        axios.get('/api/produk-list').then(res => {
            res.data.forEach(item => {
                let opt = document.createElement('option');
                opt.value = item;
                opt.innerHTML = item;
                selectBarang.appendChild(opt);
            });
        });

        // 2. Fungsi untuk Render/Update Chart
        function renderChart(namaBarang = 'Semua') {
            axios.get(`/api/v1/statistik?barang=${namaBarang}`)
                .then(response => {
                    if (myChart) myChart.destroy(); // Hapus chart lama sebelum buat baru

                    myChart = new Chart(ctx, {
                        type: 'line', // Menggunakan line chart agar terlihat beda
                        data: response.data,
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            tension: 0.3 // Membuat garis melengkung lembut
                        }
                    });
                });
        }

        // 3. Event listener saat dropdown berubah
        selectBarang.addEventListener('change', (e) => {
            renderChart(e.target.value);
        });

        // Jalankan saat pertama kali dimuat
        renderChart();
    </script>
</body>

</html>
