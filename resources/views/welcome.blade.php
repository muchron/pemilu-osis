@extends('app')

@section('content')
    <div class="container">
        <h4 class="mb-0">Selamat Datang di Aplikasi Pemilu OSIS</h4>
        <p class="">Gunakan panel admin untuk mengelola data siswa, kandidat, dan pemilihan.</p>
        <div class="row justify-content-center">
            <div class="col-md-3 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h5 class="mb-0">Total Siswa</h5>
                    </div>
                    <div class="card-body text-center">
                        <h1 class="text-center m-0">{{ $statistik['total_siswa'] }}</h1>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h5 class="mb-0">Sudah Memilih</h5>
                    </div>
                    <div class="card-body text-center">
                        <h1 class="text-center m-0">{{ $statistik['sudah_memilih'] }}</h1>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h5 class="mb-0">Belum Memilih</h5>
                    </div>
                    <div class="card-body text-center">
                        <h1 class="text-center m-0">{{ $statistik['belum_memilih'] }}</h1>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h5 class="mb-0">Persentase Memilih</h5>
                    </div>
                    <div class="card-body text-center">
                        <h1 class="text-center m-0">{{ $statistik['persentase_memilih'] }}%</h1>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h5 class="mb-0">Hasil Perolehan Suara Real-Time</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="chart-info" style="position: relative; max-height:60vh; width:100%">
                                    <canvas id="chartVoting"></canvas>
                                </div>
                            </div>
                            <div class="col-md-6">
                                @forelse ($kandidat as $item => $value)
                                    @php
                                        $demon = $kandidat->sum('pemilihan_count');
                                        $persen = $demon > 0 ? ($value->pemilihan_count / $demon) * 100 : 0;
                                    @endphp
                                    <div class="card mb-3" style="max-width: 540px;">
                                        <div class="row g-0">
                                            <div class="col-md-4">
                                                <img src="{{ asset('storage/' . $value->foto) }}" class="img-fluid rounded-start" alt="...">
                                            </div>
                                            <div class="col-md-8">
                                                <div class="card-body">
                                                    <h5 class="card-title m-0">{{ $value->id_kandidat }}. {{ $value->nama }}</h5>
                                                    <div class="card-text">Jumlah Pemilih : {{ $value->pemilihan_count }} / <strong>{{ round($persen, 1) }}%</strong></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                @endforelse
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener("DOMContentLoaded", function(event) {
            const ctx = document.getElementById('chartVoting').getContext('2d');
            const dataJson = @json($kandidat)

            const namaKandidat = dataJson.map((item) => item.nama)
            const jumlah = dataJson.map((item) => item.pemilihan_count)
            new Chart(ctx, {
                type: 'pie', // Tipe grafik Pie
                data: {
                    labels: namaKandidat,
                    datasets: [{
                        label: 'Jumlah Suara',
                        data: jumlah,
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.7)',
                            'rgba(54, 162, 235, 0.7)',
                            'rgba(255, 206, 86, 0.7)',
                            'rgba(75, 192, 192, 0.7)',
                            'rgba(153, 102, 255, 0.7)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    let value = context.raw;
                                    let percentage = total > 0 ? ((value / total) * 100).toFixed(1) + '%' : '0%';
                                    return `${context.label}: ${value} Suara (${percentage})`;
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
