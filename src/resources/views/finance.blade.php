@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest"></script>

<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
    .card-neo { 
        background: white; 
        border: 3px solid #000; 
        box-shadow: 8px 8px 0px #000; 
        transition: all 0.2s ease; 
        border-radius: 24px;
        position: relative;
        overflow: hidden;
    }
    .card-neo:hover { transform: translate(-2px, -2px); box-shadow: 12px 12px 0px #000; }
    .btn-neo {
        background: #000; color: #fff; border: 3px solid #000;
        padding: 10px 24px; border-radius: 14px; font-weight: 800;
        transition: all 0.2s ease; cursor: pointer;
    }
    .btn-neo:hover { background: #6366f1; border-color: #000; transform: translateY(-2px); box-shadow: 4px 4px 0px #000; }
    .input-neo {
        border: 3px solid #000; border-radius: 12px; padding: 8px 12px;
        font-weight: 700; outline: none;
    }
    .stats-label { font-size: 0.75rem; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 1px; }
    .stats-value { font-size: 1.8rem; font-weight: 900; margin: 5px 0; letter-spacing: -1px; }
</style>

<div style="padding: 20px 0; max-width: 1400px; margin: auto;">
    
    {{-- HEADER & FILTER SECTION --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; flex-wrap: wrap; gap: 20px;">
        <div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px;">
                <div style="background: #6366f1; width: 40px; height: 10px; border-radius: 5px; border: 2px solid #000;"></div>
                <span style="font-weight: 800; font-size: 0.9rem; color: #6366f1;">FINANCIAL ANALYTICS</span>
            </div>
            <h1 style="font-weight: 900; font-size: 3.5rem; margin: 0; letter-spacing: -4px; line-height: 0.8;">
                FIZA<span style="color: #6366f1;">CORE</span> <span style="font-weight: 400; color: #cbd5e1;">/</span> FINANCE
            </h1>
        </div>
{{-- Letakkan di bawah Judul FIZACORE / FINANCE --}}
@if(count($finance->unmatched) > 0)
<div style="background: #FFFBEB; border: 2px solid #F59E0B; padding: 15px; border-radius: 15px; margin-bottom: 25px; color: #92400E;">
    <div style="display: flex; align-items: center; gap: 10px; font-weight: 800; margin-bottom: 5px;">
        <i data-lucide="alert-triangle"></i>
        <span>DATA HARGA TIDAK DITEMUKAN</span>
    </div>
    <p style="font-size: 0.85rem; margin: 0;">
        Sistem menemukan unit DONE tapi harganya Rp 0 karena data berikut tidak ada di <b>Master Data > Labors</b>:<br>
        <code style="background: #FEF3C7; padding: 2px 5px; border-radius: 4px;">{{ implode(', ', $finance->unmatched) }}</code>
    </p>
</div>
@endif
        <form action="{{ route('finance.index') }}" method="GET" style="display: flex; align-items: center; gap: 12px; background: #fff; padding: 15px 25px; border: 3px solid #000; border-radius: 20px; box-shadow: 6px 6px 0px #000;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <i data-lucide="calendar" style="width: 18px; color: #6366f1;"></i>
                <input type="date" name="start_date" value="{{ $startDate }}" class="input-neo" style="border: none; background: transparent;">
                <span style="font-weight: 900;">TO</span>
                <input type="date" name="end_date" value="{{ $endDate }}" class="input-neo" style="border: none; background: transparent;">
            </div>
            <button type="submit" class="btn-neo">UPDATE DATA</button>
        </form>
    </div>

    {{-- MAIN STATS GRID --}}

    {{-- Letakkan di bawah Grid Utama atau buat baris baru --}}
<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px;">
    
    <div class="card-neo" style="padding: 20px; background: #F0F9FF; border-color: #0ea5e9;">
        <p class="stats-label" style="color: #0ea5e9;">Warranty Revenue</p>
        <h3 style="font-weight: 900; margin: 0; font-size: 1.5rem;">
            Rp {{ number_format($finance->revenue_warranty, 0, ',', '.') }}
        </h3>
        <p style="font-size: 0.65rem; font-weight: 700; color: #0ea5e9; margin-top: 5px;">KLAIM JASA KE BRAND</p>
    </div>

    <div class="card-neo" style="padding: 20px; background: #FAF5FF; border-color: #a855f7;">
        <p class="stats-label" style="color: #a855f7;">Out Warranty Revenue</p>
        <h3 style="font-weight: 900; margin: 0; font-size: 1.5rem;">
            Rp {{ number_format($finance->revenue_out_warranty, 0, ',', '.') }}
        </h3>
        <p style="font-size: 0.65rem; font-weight: 700; color: #a855f7; margin-top: 5px;">CASH DARI CUSTOMER</p>
    </div>

</div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; margin-bottom: 40px;">
        
        <div class="card-neo" style="padding: 30px; background: #EEF2FF;">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <p class="stats-label">Net Revenue Boss</p>
                    <h2 class="stats-value">Rp {{ number_format($finance->total_boss ?? 0, 0, ',', '.') }}</h2>
                </div>
                <div style="background: #6366f1; padding: 10px; border-radius: 12px; border: 2px solid #000;">
                    <i data-lucide="trending-up" style="color: white;"></i>
                </div>
            </div>
            <div style="margin-top: 20px; height: 8px; background: #e2e8f0; border: 2px solid #000; border-radius: 10px;">
                <div style="width: 75%; height: 100%; background: #6366f1; border-radius: 5px;"></div>
            </div>
            <p style="font-size: 0.7rem; font-weight: 700; margin-top: 10px; color: #475569;">KLAIM BRAND & OMSET UNIT</p>
        </div>

        <div class="card-neo" style="padding: 30px; background: #FFF1F2;">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <p class="stats-label">Technician Payout</p>
                    <h2 class="stats-value">Rp {{ number_format($finance->total_teknisi ?? 0, 0, ',', '.') }}</h2>
                </div>
                <div style="background: #f43f5e; padding: 10px; border-radius: 12px; border: 2px solid #000;">
                    <i data-lucide="users" style="color: white;"></i>
                </div>
            </div>
            <div style="margin-top: 20px; height: 8px; background: #e2e8f0; border: 2px solid #000; border-radius: 10px;">
                <div style="width: 60%; height: 100%; background: #f43f5e; border-radius: 5px;"></div>
            </div>
            <p style="font-size: 0.7rem; font-weight: 700; margin-top: 10px; color: #9f1239;">HAK JASA PENGERJAAN TEKNISI</p>
        </div>

        @php $profit = ($finance->total_boss ?? 0) - ($totalModal ?? 0); @endphp
        <div class="card-neo" style="padding: 30px; background: #F0FDF4; border-color: #16a34a;">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <p class="stats-label" style="color: #16a34a;">Estimated Profit</p>
                    <h2 class="stats-value" style="color: #15803d;">Rp {{ number_format($profit, 0, ',', '.') }}</h2>
                </div>
                <div style="background: #22c55e; padding: 10px; border-radius: 12px; border: 2px solid #000;">
                    <i data-lucide="dollar-sign" style="color: white;"></i>
                </div>
            </div>
            <p style="font-size: 0.7rem; font-weight: 800; margin-top: 25px; color: #16a34a;">REVENUE BOSS - OPERASIONAL</p>
        </div>

    </div>

    {{-- SECONDARY STATS & CHART --}}
    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px;">
        
        <div class="card-neo" style="padding: 35px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h3 style="font-weight: 900; margin: 0;">PERFORMANCE TRAFFIC</h3>
                <span style="font-size: 0.7rem; font-weight: 800; background: #f1f5f9; padding: 5px 12px; border-radius: 20px; border: 2px solid #000;">DAILY UNITS</span>
            </div>
            <div style="height: 350px;">
                <canvas id="financeChart"></canvas>
            </div>
        </div>

        <div style="display: grid; gap: 25px;">
            
            <div class="card-neo" style="padding: 25px; border-left: 10px solid #000;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <i data-lucide="briefcase" style="width: 24px; color: #64748b;"></i>
                    <div>
                        <p class="stats-label" style="margin: 0;">Operational Modal</p>
                        <h4 style="margin: 0; font-weight: 900; font-size: 1.4rem;">Rp {{ number_format($totalModal ?? 0, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>

            <div class="card-neo" style="padding: 25px; background: #FEF9C3;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <i data-lucide="alert-circle" style="width: 24px; color: #854d0e;"></i>
                    <div>
                        <p class="stats-label" style="margin: 0; color: #854d0e;">Teknisi Debts (Piutang)</p>
                        <h4 style="margin: 0; font-weight: 900; font-size: 1.4rem;">Rp {{ number_format($totalPiutang ?? 0, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>

            <div class="card-neo" style="padding: 25px;">
                <h4 style="font-weight: 900; margin-bottom: 20px; font-size: 1rem;">UNIT STATUS SUMMARY</h4>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    @foreach(['DONE' => '#22c55e', 'PENDING' => '#f59e0b', 'NEW' => '#6366f1'] as $s => $color)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 15px; background: #f8fafc; border: 2px solid #000; border-radius: 12px;">
                        <span style="font-weight: 800; color: {{ $color }};">{{ $s }}</span>
                        <span style="font-weight: 900;">{{ $statusCounts[$s] ?? 0 }} Units</span>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    lucide.createIcons();
    
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('financeChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(99, 102, 241, 0.4)');
        gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartData->pluck('date')) !!},
                datasets: [{
                    label: 'Units Completed',
                    data: {!! json_encode($chartData->pluck('count')) !!},
                    borderColor: '#000',
                    borderWidth: 5,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 8,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#6366f1',
                    pointBorderWidth: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { 
                        beginAtZero: true,
                        ticks: { font: { weight: 'bold' } },
                        grid: { borderDash: [5, 5] }
                    },
                    x: { 
                        ticks: { font: { weight: 'bold' } },
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endsection