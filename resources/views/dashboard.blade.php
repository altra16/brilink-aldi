@extends('layouts.app')
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Pastikan elemen-elemen yang dibutuhkan ada
        const chartCanvas = document.getElementById('myAreaChart');
        const yearSelect = document.getElementById('tahun');

        if (!chartCanvas || !yearSelect) {
            console.error('Required elements not found');
            return;
        }

        const ctx = chartCanvas.getContext('2d');
        let myChart = null;

        function fetchChartData(year) {
            fetch(`/dashboard/data-transaksi/${year}`)
                .then(response => response.json())
                .then(data => {
                    console.log('Received chart data:', data);

                    const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

                    // Hapus chart sebelumnya jika ada
                    if (myChart) {
                        myChart.destroy();
                    }

                    myChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Jumlah Transaksi',
                                data: data,
                                backgroundColor: 'rgba(78, 115, 223, 0.2)',
                                borderColor: 'rgba(78, 115, 223, 1)',
                                pointRadius: 5,
                                pointBackgroundColor: labels.map((label, index) => 
                                    data[index] > 0 ? 'red' : 'rgba(78, 115, 223, 1)'
                                ),
                                pointBorderColor: 'rgba(78, 115, 223, 1)',
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        precision: 0
                                    }
                                }
                            },
                            plugins: {
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return `Transaksi: ${context.parsed.y}`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                })
                .catch(error => {
                    console.error('Error fetching chart data:', error);
                });
        }

        // Event listener untuk pemilihan tahun
        yearSelect.addEventListener('change', function () {
            fetchChartData(this.value);
        });

        // Muat data untuk tahun saat ini
        const currentYear = new Date().getFullYear();
        
        // Set tahun saat ini sebagai terpilih di dropdown
        Array.from(yearSelect.options).forEach(option => {
            if (option.value == currentYear) {
                option.selected = true;
            }
        });

        // Ambil data untuk tahun saat ini
        fetchChartData(currentYear);
    });
</script>
@endsection
@section('content')
    <h1>Dashboard</h1>

    <div class="row">
        <!-- Saldo Cash -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Saldo Cash</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($saldoCash, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wallet fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Saldo Rekening -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Saldo Rekening</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($saldoRekening, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-bank fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Total Saldo -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Saldo
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-check-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Total Laba -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Laba</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalLaba, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <label for="tahun">Pilih Tahun:</label>
            <select id="tahun" class="form-control">
                @for ($i = now()->year; $i >= 2000; $i--)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </div>
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Jumlah Transaksi Per Bulan</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="myAreaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
