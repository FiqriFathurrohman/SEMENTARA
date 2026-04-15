@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root { 
        --p-brand: #6366f1; 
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

    .dashboard-container { 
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

<div class="dashboard-container" x-data="modalManager()">
    <header class="page-header">
        <div class="header-title">
            <h1>MONITORING MODAL</h1>
            <p>Kelola Kas Operasional & Hutang Teknisi FizaCore</p>
        </div>
        <div class="balance-card">
            <div style="background: var(--p-dark); padding: 12px; border-radius: 12px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            </div>
            <div>
                <div style="font-size: 10px; font-weight: 900; text-transform: uppercase; opacity: 0.9;">Saldo Global Saat Ini</div>
                <div style="font-size: 28px; font-weight: 900; letter-spacing: -1px;">Rp {{ number_format($totalGlobal, 0, ',', '.') }}</div>
            </div>
        </div>
    </header>

    <div class="stats-grid">
        @foreach($summaries as $summary)
        <div class="stat-box">
            <div class="label">{{ $summary->name }}</div>
            <div class="value">Rp {{ number_format($summary->total, 0, ',', '.') }}</div>
            <div style="margin-top: 12px; font-size: 12px; font-weight: 800;">
                <span style="color: var(--p-brand);">{{ $summary->count }}</span> Transaksi Aktif
            </div>
        </div>
        @endforeach
    </div>

    <div class="layout-grid">
        <div class="card-panel">
            <div class="card-head">
                <h3>RIWAYAT TRANSAKSI TERAKHIR</h3>
                <div style="font-weight: 800; font-size: 11px; background: var(--p-dark); color: white; padding: 4px 10px; border-radius: 20px;">TOP 10 DATA</div>
            </div>
            <div class="table-wrapper">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>TANGGAL</th>
                            <th>TEKNISI</th>
                            <th>KATEGORI</th>
                            <th>KETERANGAN</th>
                            <th style="text-align: right;">JUMLAH</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($capitals as $c)
                        <tr>
                            <td style="color: #64748b;">{{ date('d/m/Y', strtotime($c->date)) }}</td>
                            <td><span class="badge-tech">{{ $c->technician->name }}</span></td>
                            <td><span style="border-bottom: 3px solid var(--p-brand);">{{ $c->category }}</span></td>
                            <td style="color: #64748b; font-size: 13px;">{{ $c->note ?? '-' }}</td>
                            <td style="text-align: right; font-size: 16px; font-weight: 900;">
                                Rp {{ number_format($c->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 60px; font-weight: 800; color: var(--p-danger);">BELUM ADA DATA TRANSAKSI MASUK 🗿</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <aside>
            <div class="card-panel" style="position: sticky; top: 20px; border-color: var(--p-brand);">
                <div class="card-head" style="background: var(--p-brand); color: white; border-bottom-color: var(--p-dark);">
                    <h3 style="color: white;">INPUT DATA BARU</h3>
                </div>
                <div class="form-body">
                    <div class="input-wrapper">
                        <label>Pilih Teknisi</label>
                        <select x-model="form.technician_id" class="custom-input">
                            <option value="">-- SIAPA TEKNISINYA? --</option>
                            @foreach($technicians as $t)
                            <option value="{{ $t->id }}">{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="input-wrapper">
                        <label>Kategori Pengeluaran</label>
                        <input type="text" x-model="form.category" list="cats" placeholder="Contoh: Sparepart" class="custom-input">
                        <datalist id="cats">
                            <option value="Bensin">
                            <option value="Alat Kerja">
                            <option value="Sparepart">
                            <option value="Kas Bon">
                        </datalist>
                    </div>

                    <div class="input-wrapper">
                        <label>Nominal (Rp)</label>
                        <input type="text" 
                               :value="formatDisplay(form.amount)" 
                               @input="updateAmount($event.target.value)" 
                               class="custom-input" 
                               placeholder="Rp 0"
                               style="font-size: 20px; color: var(--p-brand);">
                    </div>

                    <div class="input-wrapper">
                        <label>Tanggal Transaksi</label>
                        <input type="date" x-model="form.date" class="custom-input">
                    </div>

                    <div class="input-wrapper">
                        <label>Catatan Tambahan</label>
                        <textarea x-model="form.note" class="custom-input" rows="3" style="resize: none;" placeholder="Tulis detail di sini..."></textarea>
                    </div>

                    <button @click="submitForm()" :disabled="isLoading" class="btn-submit">
                        <span x-show="!isLoading">SIMPAN DATA MODAL 🚀</span>
                        <span x-show="isLoading">LAGI PROSES...</span>
                    </button>
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
// LOGIC TETAP SAMA SEPERTI ASLINYA
function modalManager() {
    return {
        form: {
            technician_id: '',
            category: '',
            amount: 0,
            date: new Date().toISOString().split('T')[0],
            note: ''
        },
        isLoading: false,

        formatDisplay(val) {
            if (!val || val === 0) return '';
            return 'Rp ' + val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        },

        updateAmount(val) {
            let number = val.replace(/[^0-9]/g, '');
            this.form.amount = number ? parseInt(number) : 0;
        },

        async submitForm() {
            if(!this.form.technician_id || !this.form.amount || !this.form.category) {
                alert('Waduh! Teknisi, Kategori, dan Jumlah jangan dikosongin ya.');
                return;
            }

            this.isLoading = true;
            try {
                const res = await fetch("{{ route('modal.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(this.form)
                });
                
                const data = await res.json();
                if(data.success) {
                    alert('✅ Mantap! Data modal berhasil disimpan.');
                    window.location.reload();
                } else {
                    alert('❌ Gagal Bos: ' + (data.message || 'Coba cek lagi datanya.'));
                }
            } catch (e) {
                alert('❌ Koneksi bermasalah. Server lagi pusing kayaknya.');
            } finally {
                this.isLoading = false;
            }
        }
    }
}
</script>
@endsection