@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">Dashboard</h1>
        <p class="text-gray-600">Monitoring produksi telur real-time</p>
    </div>

    <!-- Period Selector -->
    <div class="mb-6 flex gap-2 flex-wrap">
        <a href="{{ route('dashboard', ['period' => 'daily']) }}" 
           class="px-4 py-2 rounded-lg font-semibold transition {{ $period === 'daily' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-800 hover:bg-gray-300' }}">
            📅 Harian
        </a>
        <a href="{{ route('dashboard', ['period' => 'weekly']) }}" 
           class="px-4 py-2 rounded-lg font-semibold transition {{ $period === 'weekly' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-800 hover:bg-gray-300' }}">
            📊 Mingguan
        </a>
        <a href="{{ route('dashboard', ['period' => 'monthly']) }}" 
           class="px-4 py-2 rounded-lg font-semibold transition {{ $period === 'monthly' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-800 hover:bg-gray-300' }}">
            📈 Bulanan
        </a>
        <a href="{{ route('dashboard', ['period' => 'yearly']) }}" 
           class="px-4 py-2 rounded-lg font-semibold transition {{ $period === 'yearly' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-800 hover:bg-gray-300' }}">
            📉 Tahunan
        </a>
    </div>

    <!-- Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Total Kandang</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalBarns }}</p>
                </div>
                <div class="text-4xl text-blue-500">🏠</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Total Baris</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalLines }}</p>
                </div>
                <div class="text-4xl text-green-500">📍</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Total Telur</p>
                    <p class="text-3xl font-bold text-gray-900">
                        @if($period === 'daily')
                            {{ number_format($dailyStats['totalEggs']) }}
                        @elseif($period === 'weekly')
                            {{ number_format($weeklyStats['totalEggs']) }}
                        @elseif($period === 'monthly')
                            {{ number_format($monthlyStats['totalEggs']) }}
                        @else
                            {{ number_format($yearlyStats['totalEggs']) }}
                        @endif
                    </p>
                </div>
                <div class="text-4xl text-yellow-500">🥚</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-semibold">Ayam Mati</p>
                    <p class="text-3xl font-bold text-gray-900">
                        @if($period === 'daily')
                            {{ $dailyStats['totalDeadChickens'] }}
                        @elseif($period === 'weekly')
                            {{ $weeklyStats['totalDeadChickens'] }}
                        @elseif($period === 'monthly')
                            {{ $monthlyStats['totalDeadChickens'] }}
                        @else
                            {{ $yearlyStats['totalDeadChickens'] }}
                        @endif
                    </p>
                </div>
                <div class="text-4xl text-red-500">💀</div>
            </div>
        </div>
    </div>

    <!-- Daily Report -->
    @if($period === 'daily')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">📊 Laporan Harian - {{ \Carbon\Carbon::parse($dailyStats['date'])->format('d M Y') }}</h2>
            
            <div class="mb-6">
                <p class="text-gray-600 mb-2">Total Rekaman: <span class="font-bold text-lg">{{ $dailyStats['recordCount'] }}</span></p>
            </div>

            <canvas id="dailyChart" height="80"></canvas>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Per Kandang</h3>
            <div class="space-y-3">
                @forelse($dailyStats['byBarn'] as $barnName => $data)
                    <div class="border-b pb-3">
                        <p class="font-semibold text-gray-800">{{ $barnName }}</p>
                        <p class="text-sm text-gray-600">🥚 {{ number_format($data['eggs']) }} telur</p>
                        <p class="text-sm text-gray-600">💀 {{ $data['dead'] }} ayam</p>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Belum ada data hari ini</p>
                @endforelse
            </div>
        </div>
    </div>
    @endif

    <!-- Weekly Report -->
    @if($period === 'weekly')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">📊 Laporan Mingguan (7 Hari Terakhir)</h2>
            
            <div class="mb-6 grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 text-sm">Rata-rata per hari</p>
                    <p class="text-2xl font-bold text-blue-600">{{ number_format($weeklyStats['avgEggsPerDay']) }} telur</p>
                </div>
            </div>

            <canvas id="weeklyChart" height="80"></canvas>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Breakdown Harian</h3>
            <div class="space-y-3 max-h-96 overflow-y-auto">
                @forelse($weeklyStats['dailyBreakdown'] as $day)
                    <div class="border-b pb-3">
                        <p class="font-semibold text-gray-800">{{ $day['day'] }} - {{ \Carbon\Carbon::parse($day['date'])->format('d M') }}</p>
                        <p class="text-sm text-gray-600">🥚 {{ number_format($day['eggs']) }} telur</p>
                        <p class="text-sm text-gray-600">💀 {{ $day['dead'] }} ayam</p>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Belum ada data</p>
                @endforelse
            </div>
        </div>
    </div>
    @endif

    <!-- Monthly Report -->
    @if($period === 'monthly')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">📊 Laporan Bulanan (30 Hari Terakhir)</h2>
            
            <div class="mb-6 grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 text-sm">Rata-rata per hari</p>
                    <p class="text-2xl font-bold text-blue-600">{{ number_format($monthlyStats['avgEggsPerDay']) }} telur</p>
                </div>
            </div>

            <canvas id="monthlyChart" height="80"></canvas>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Per Minggu</h3>
            <div class="space-y-3">
                @forelse($monthlyStats['weeklyBreakdown'] as $week)
                    <div class="border-b pb-3">
                        <p class="font-semibold text-gray-800">{{ $week['week'] }}</p>
                        <p class="text-sm text-gray-600">🥚 {{ number_format($week['eggs']) }} telur</p>
                        <p class="text-sm text-gray-600">💀 {{ $week['dead'] }} ayam</p>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Belum ada data</p>
                @endforelse
            </div>
        </div>
    </div>
    @endif

    <!-- Yearly Report -->
    @if($period === 'yearly')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">📊 Laporan Tahunan (365 Hari Terakhir)</h2>
            
            <div class="mb-6 grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 text-sm">Rata-rata per hari</p>
                    <p class="text-2xl font-bold text-blue-600">{{ number_format($yearlyStats['avgEggsPerDay']) }} telur</p>
                </div>
            </div>

            <canvas id="yearlyChart" height="80"></canvas>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Per Bulan</h3>
            <div class="space-y-3 max-h-96 overflow-y-auto">
                @forelse($yearlyStats['monthlyBreakdown'] as $month)
                    <div class="border-b pb-3">
                        <p class="font-semibold text-gray-800">{{ $month['month'] }}</p>
                        <p class="text-sm text-gray-600">🥚 {{ number_format($month['eggs']) }} telur</p>
                        <p class="text-sm text-gray-600">💀 {{ $month['dead'] }} ayam</p>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">Belum ada data</p>
                @endforelse
            </div>
        </div>
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Daily Chart
    @if($period === 'daily')
    const dailyCtx = document.getElementById('dailyChart');
    if (dailyCtx) {
        new Chart(dailyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($dailyStats['chartData']['labels']) !!},
                datasets: [
                    {
                        label: 'Telur Terkumpul',
                        data: {!! json_encode($dailyStats['chartData']['eggs']) !!},
                        backgroundColor: '#FBBF24',
                        borderColor: '#F59E0B',
                        borderWidth: 1
                    },
                    {
                        label: 'Ayam Mati',
                        data: {!! json_encode($dailyStats['chartData']['dead']) !!},
                        backgroundColor: '#EF4444',
                        borderColor: '#DC2626',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    @endif

    // Weekly Chart
    @if($period === 'weekly')
    const weeklyCtx = document.getElementById('weeklyChart');
    if (weeklyCtx) {
        new Chart(weeklyCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($weeklyStats['chartData']['labels']) !!},
                datasets: [
                    {
                        label: 'Telur Terkumpul',
                        data: {!! json_encode($weeklyStats['chartData']['eggs']) !!},
                        borderColor: '#FBBF24',
                        backgroundColor: 'rgba(251, 191, 36, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Ayam Mati',
                        data: {!! json_encode($weeklyStats['chartData']['dead']) !!},
                        borderColor: '#EF4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    @endif

    // Monthly Chart
    @if($period === 'monthly')
    const monthlyCtx = document.getElementById('monthlyChart');
    if (monthlyCtx) {
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($monthlyStats['chartData']['labels']) !!},
                datasets: [
                    {
                        label: 'Telur Terkumpul',
                        data: {!! json_encode($monthlyStats['chartData']['eggs']) !!},
                        backgroundColor: '#FBBF24',
                        borderColor: '#F59E0B',
                        borderWidth: 1
                    },
                    {
                        label: 'Ayam Mati',
                        data: {!! json_encode($monthlyStats['chartData']['dead']) !!},
                        backgroundColor: '#EF4444',
                        borderColor: '#DC2626',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    @endif

    // Yearly Chart
    @if($period === 'yearly')
    const yearlyCtx = document.getElementById('yearlyChart');
    if (yearlyCtx) {
        new Chart(yearlyCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($yearlyStats['chartData']['labels']) !!},
                datasets: [
                    {
                        label: 'Telur Terkumpul',
                        data: {!! json_encode($yearlyStats['chartData']['eggs']) !!},
                        borderColor: '#FBBF24',
                        backgroundColor: 'rgba(251, 191, 36, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Ayam Mati',
                        data: {!! json_encode($yearlyStats['chartData']['dead']) !!},
                        borderColor: '#EF4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    @endif
</script>
@endsection
