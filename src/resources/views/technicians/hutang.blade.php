@extends('layouts.app')

@section('title', 'Monitoring Hutang Teknisi - FizaCore Pro')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    /* NEO-BRUTALISM UI SYSTEM - FIZACORE PRO (HUTANG EDITION) */
    :root { 
        --p-brand: #6366f1; /* Indigo */
        --p-dark: #000000; 
        --p-bg: #f0f2f5; 
        --p-surface: #ffffff;
        --p-success: #00ff88;
        --p-danger: #ff4d4d;
    }

    body { 
        background-color: var(--p-bg); 
        font-family: 'Plus Jakarta Sans', sans-serif; 
        color: var(--p-dark);
    }

    .fiza-container { 
        padding: 20px; 
        max-width: 1500px; 
        margin: 0 auto; 
    }

    /* HEADER: NEO-STYLE */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
        border-bottom: 5px solid var(--p-dark);
        padding-bottom: 20px;
    }

    .header-title h1 { font-weight: 900; font-size: 32px; color: var(--p-dark); margin: 0; letter-spacing: -2px; text-transform: uppercase; }
    .header-title p { font-weight: 700; color: #64748b; margin: 5px 0 0 0; font-size: 14px; }

    .balance-card {
        background: var(--p-brand);
        color: white;
        padding: 20px 30px;
        border: 4px solid var(--p-dark);
        border-radius: 20px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 8px 8px 0px var(--p-dark);
    }

    /* STATS GRID */
    .stats-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); 
        gap: 20px; 
        margin-bottom: 40px; 
    }

    .stat-box { 
        background: white; 
        padding: 24px; 
        border-radius: 20px; 
        border: 3px solid var(--p-dark);
        box-shadow: 6px 6px 0px var(--p-dark);
        transition: 0.2s;
    }

    .stat-box:hover { transform: translate(-3px, -3px); box-shadow: 10px 10px 0px var(--p-dark); }
    .stat-box .label { font-size: 11px; font-weight: 900; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
    .stat-box .value { font-size: 24px; font-weight: 900; color: var(--p-dark); margin-top: 8px; letter-spacing: -1px; }

    /* LAYOUT SPLIT */
    .layout-grid { 
        display: grid; 
        grid-template-columns: 1fr 400px; 
        gap: 30px; 
    }

    @media (max-width: 1100px) { .layout-grid { grid-template-columns: 1fr; } }

    .card-panel { 
        background: white; 
        border-radius: 24px; 
        border: 4px solid var(--p-dark); 
        overflow: hidden;
        box-shadow: 10px 10px 0px rgba(0,0,0,0.05);
    }

    .card-head { 
        padding: 20px 24px; 
        border-bottom: 4px solid var(--p-dark); 
        display: flex; 
        justify-content: space-between; 
        align-items: center;
        background: #f8fafc;
    }
    .card-head h3 { margin: 0; font-size: 18px; font-weight: 900; text-transform: uppercase; letter-spacing: -0.5px; }

    /* TABLE NEO-STYLE */
    .table-wrapper { width: 100%; overflow-x: auto; }
    .modern-table { width: 100%; border-collapse: collapse; }
    .modern-table th { background: var(--p-dark); padding: 16px 24px; text-align: left; font-size: 11px; color: white; text-transform: uppercase; font-weight: 800; }
    .modern-table td { padding: 16px 24px; font-size: 14px; border-bottom: 2px solid #f1f5f9; font-weight: 700; }

    /* FORM NEO-STYLE */
    .form-body { padding: 30px; background: white; }
    .input-wrapper { margin-bottom: 20px; }
    .input-wrapper label { display: block; font-size: 12px; font-weight: 900; margin-bottom: 8px; color: var(--p-dark); text-transform: uppercase; }
    
    .custom-input { 
        width: 100%; 
        padding: 15px; 
        border: 3px solid var(--p-dark); 
        border-radius: 12px; 
        font-family: inherit;
        font-weight: 700;
        transition: 0.2s;
        box-sizing: border-box;
        background: #f8fafc;
    }

    .custom-input:focus { outline: none; background: white; box-shadow: 4px 4px 0px var(--p-brand); transform: translate(-2px, -2px); }

    .btn-submit { 
        width: 100%; 
        background: var(--p-brand); 
        color: white; 
        padding: 18px; 
        border-radius: 15px; 
        border: 3px solid var(--p-dark); 
        font-weight: 900; 
        font-size: 16px;
        cursor: pointer; 
        transition: 0.2s;
        box-shadow: 6px 6px 0px var(--p-dark);
        display: flex;
        justify-content: center;
        gap: 10px;
        text-transform: uppercase;
    }

    .btn-submit:hover { transform: translate(-3px, -3px); box-shadow: 10px 10px 0px var(--p-dark); }
    .btn-submit:active { transform: translate(0px, 0px); box-shadow: 2px 2px 0px var(--p-dark); }

    .badge-tech { 
        background: #000; 
        color: #fff; 
        padding: 6px 12px; 
        border-radius: 8px; 
        font-weight: 800; 
        font-size: 11px;
        border: 2px solid var(--p-dark);
    }
    
    [x-cloak] { display: none !important; }
</style>

<div class="fiza-container" x-data="hutangManager()">
    <header class="page-header">
        <div class="header-title">
            <h1>MONITORING HUTANG</h1>
            <p>Kelola Saldo Pinjaman & Setoran Operasional Teknisi FizaCore</p>
        </div>
        <div class="balance-card">
            <div style="background: var(--p-dark); padding: 12px; border-radius: 12px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
            </div>
            <div>
                <div style="font-size: 10px; font-weight: 900; text-transform: uppercase; opacity: 0.9;">Total Piutang Global</div>
                <div style="font-size: 28px; font-weight: 900; letter-spacing: -1px;">Rp {{ number_format($summaries->sum('sisa'), 0, ',', '.') }}</div>
            </div>
        </div>
    </header>

    <div class="stats-grid">
        @foreach($summaries as $summary)
        <div class="stat-box">
            <div class="label">{{ $summary->name }}</div>
            <div class="value" style="color: {{ $summary->sisa > 0 ? 'var(--p-danger)' : 'var(--p-success)' }}">
                Rp {{ number_format($summary->sisa, 0, ',', '.') }}
            </div>
            <div style="margin-top: 12px; font-size: 12px; font-weight: 800;">
                Status: 
                <span style="color: {{ $summary->sisa > 0 ? 'var(--p-danger)' : 'var(--p-success)' }}">
                    {{ $summary->sisa > 0 ? 'ADA HUTANG' : 'LUNAS' }}
                </span>
            </div>
        </div>
        @endforeach
    </div>

    <div class="layout-grid">
        <div class="card-panel">
            <div class="card-head">
                <h3>LOG TRANSAKSI TERAKHIR</h3>
                <div style="font-weight: 800; font-size: 11px; background: var(--p-dark); color: white; padding: 4px 10px; border-radius: 20px;">TOP 10 DATA</div>
            </div>
            <div class="table-wrapper">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>TANGGAL</th>
                            <th>TEKNISI</th>
                            <th>TIPE</th>
                            <th>KETERANGAN</th>
                            <th style="text-align: right;">JUMLAH</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($debts as $item)
                        <tr>
                            <td style="color: #64748b;">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td><span class="badge-tech">{{ $item->technician->name }}</span></td>
                            <td>
                                <span class="badge-status" style="{{ $item->type === 'PINJAM' ? 'background:#fff1f2; color:#e11d48; border: 2px solid #000; padding: 4px 8px; border-radius: 5px;' : 'background:#f0fdf4; color:#16a34a; border: 2px solid #000; padding: 4px 8px; border-radius: 5px;' }}">
                                    {{ $item->type === 'PINJAM' ? 'HUTANG (+)' : 'SETOR (-)' }}
                                </span>
                            </td>
                            <td style="color: #64748b; font-size: 13px;">{{ $item->note ?? 'Transaksi operasional' }}</td>
                            <td style="text-align: right; font-size: 16px; font-weight: 900; {{ $item->type === 'PINJAM' ? 'color:var(--p-danger)' : 'color:var(--p-success)' }}">
                                {{ $item->type === 'PINJAM' ? '+' : '-' }} Rp {{ number_format($item->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 60px; font-weight: 800; color: var(--p-danger);">BELUM ADA LOG TRANSAKSI 🗿</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <aside>
            <div class="card-panel" style="position: sticky; top: 20px; border-color: var(--p-brand);">
                <div class="card-head" style="background: var(--p-brand); color: white; border-bottom-color: var(--p-dark);">
                    <h3 style="color: white;">INPUT TRANSAKSI</h3>
                </div>
                <div class="form-body">
                    <form action="{{ route('hutang.store') }}" method="POST">
                        @csrf
                        <div class="input-wrapper">
                            <label>Tipe Transaksi</label>
                            <select name="type" x-model="form.type" class="custom-input" required>
                                <option value="PINJAM">HUTANG BARU (+)</option>
                                <option value="BAYAR">SETORAN BALIK (-)</option>
                            </select>
                        </div>

                        <div class="input-wrapper">
                            <label>Pilih Teknisi</label>
                            <select name="technician_id" class="custom-input" required>
                                <option value="">-- SIAPA TEKNISINYA? --</option>
                                @foreach($technicians as $tech)
                                    <option value="{{ $tech->id }}">{{ $tech->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="input-wrapper">
                            <label>Nominal (Rp)</label>
                            <input type="hidden" name="amount" :value="form.rawAmount">
                            <input type="text" 
                                   :value="formatRupiah(form.rawAmount)" 
                                   @input="updateRawAmount($event.target.value)" 
                                   class="custom-input" 
                                   placeholder="Rp 0"
                                   style="font-size: 20px; color: var(--p-brand);"
                                   required>
                        </div>

                        <div class="input-wrapper">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="custom-input" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="input-wrapper">
                            <label>Catatan / Keterangan</label>
                            <textarea name="note" class="custom-input" rows="3" style="resize: none;" placeholder="Tulis detail di sini..."></textarea>
                        </div>

                        <button type="submit" class="btn-submit">
                            SIMPAN TRANSAKSI 🚀
                        </button>
                    </form>
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
// LOGIC SAMA PERSIS DENGAN KODE ASLI ANDA
function hutangManager() {
    return {
        form: {
            type: 'PINJAM',
            rawAmount: 0 // Menyimpan angka murni
        },

        // 1. Fungsi Format Visual ke Rupiah (Rp 1.000)
        formatRupiah(val) {
            if (!val || val === 0) return '';
            return 'Rp ' + val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        },

        // 2. Fungsi Update Angka Murni dari input user
        updateRawAmount(val) {
            // Hapus semua karakter kecuali angka
            let number = val.replace(/[^0-9]/g, '');
            // Update form.rawAmount dengan angka murni
            this.form.rawAmount = number ? parseInt(number) : 0;
        }
    }
}
</script>
@endsection