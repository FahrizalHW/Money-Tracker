@extends('layouts.app')

@section('content')
<h2 class="text-xl font-semibold mb-4">Ringkasan Keuangan</h2>

<div class="grid grid-cols-3 gap-4 mb-6 text-center">
    <div class="bg-green-100 p-3 rounded">
        <p class="text-green-700 font-medium">Total Pemasukan</p>
        <h3 class="text-2xl font-bold">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
    </div>
    <div class="bg-red-100 p-3 rounded">
        <p class="text-red-700 font-medium">Total Pengeluaran</p>
        <h3 class="text-2xl font-bold">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
    </div>
    <div class="bg-blue-100 p-3 rounded">
        <p class="text-blue-700 font-medium">Saldo Sekarang</p>
        <h3 class="text-2xl font-bold">Rp {{ number_format($currentBalance, 0, ',', '.') }}</h3>
    </div>
</div>

<canvas id="balanceChart" height="100"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('balanceChart');
    const chartData = @json($chartData);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.map(item => item.date),
            datasets: [{
                label: 'Saldo Harian',
                data: chartData.map(item => item.balance),
                borderWidth: 3,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37,99,235,0.2)',
                fill: true,
                tension: 0.3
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
</script>
@endsection
