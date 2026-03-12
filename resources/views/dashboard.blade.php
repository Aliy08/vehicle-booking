<x-app-layout>
<div class="p-6">

    <h1 class="text-2xl font-bold text-[#3D6A43] mb-6">
        Dashboard Kendaraan
    </h1>

    <p class="mb-6">Role login saat ini: {{ auth()->user()->role }}</p>

    <!-- Cards -->
    <div class="grid grid-cols-3 gap-6">

        <div class="bg-[#FFFDD6] p-6 rounded shadow">
            <h2 class="text-lg font-semibold">Total Kendaraan</h2>
            <p class="text-3xl font-bold text-[#3D6A43] mt-2">
                {{ $totalVehicles }}
            </p>
        </div>

        <div class="bg-[#FFFDD6] p-6 rounded shadow">
            <h2 class="text-lg font-semibold">Kendaraan Tersedia</h2>
            <p class="text-3xl font-bold text-[#3D6A43] mt-2">
                {{ $availableVehicles }}
            </p>
        </div>

        <div class="bg-[#FFFDD6] p-6 rounded shadow">
            <h2 class="text-lg font-semibold">Kendaraan Dipakai</h2>
            <p class="text-3xl font-bold text-[#3D6A43] mt-2">
                {{ $usedVehicles }}
            </p>
        </div>

    </div>


    <!-- Grafik Pemakaian -->
    <div class="mt-10 bg-white p-6 rounded shadow">

        <h2 class="text-lg font-semibold mb-4">
            Grafik Pemakaian Kendaraan
        </h2>

        <div style="height:350px;">
            <canvas id="usageChart"></canvas>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const vehicleLabels = @json($vehicleUsage->pluck('name'));
const vehicleData = @json($vehicleUsage->pluck('total'));

const ctx = document.getElementById('usageChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: vehicleLabels,
        datasets: [{
            label: 'Jumlah Pemakaian Kendaraan',
            data: vehicleData,
            backgroundColor: '#3D6A43'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

</script>

</x-app-layout>