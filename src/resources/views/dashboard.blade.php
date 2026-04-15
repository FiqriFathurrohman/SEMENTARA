@extends('layouts.app')

@section('title', 'Fizacore Pro - Dashboard Monitoring')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    /* NEO-BRUTALISM SYSTEM - STABLE VERSION */
    :root { 
        --p-brand: #ff3e00; --p-dark: #000; --p-success: #00ff88; 
        --p-warning: #fbbf24; --p-danger: #ff4d4d; --p-sky: #38bdf8;
    }
    
    [x-cloak] { display: none !important; }
    body { background-color: #f0f2f5; font-family: 'Plus Jakarta Sans', sans-serif; color: var(--p-dark); }
    .fiza-container { padding: 20px; max-width: 1600px; margin: 0 auto; }
    
    .dashboard-header { 
        display: flex; justify-content: space-between; align-items: center; 
        margin-bottom: 2rem; border-bottom: 5px solid var(--p-dark); padding-bottom: 15px;
    }
    .brand-title h1 { font-size: 2.5rem; font-weight: 900; margin: 0; letter-spacing: -2px; }
    
    /* Tombol Utama */
    .btn-add-modern { 
        background: var(--p-brand); color: white; border: 3px solid var(--p-dark); 
        padding: 12px 25px; border-radius: 12px; font-weight: 900; cursor: pointer;
        box-shadow: 5px 5px 0px var(--p-dark); transition: 0.1s;
    }
    .btn-add-modern:hover { transform: translate(-2px, -2px); box-shadow: 7px 7px 0px var(--p-dark); }

    .filter-card { 
        background: #e2e8f0; padding: 15px; border-radius: 15px; 
        border: 3px solid var(--p-dark); margin-bottom: 1.5rem; 
    }
    .filter-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 10px; align-items: end; }

    /* Layout Grafik */
    .charts-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 1.5rem; }
    .chart-card { 
        background: white; padding: 15px; border-radius: 20px; 
        border: 3px solid var(--p-dark); box-shadow: 6px 6px 0px var(--p-dark);
        height: 320px; display: flex; flex-direction: column;
    }
    .chart-card h3 { font-size: 0.9rem; font-weight: 900; margin-bottom: 10px; text-transform: uppercase; border-left: 5px solid var(--p-brand); padding-left: 8px; }
    .chart-wrapper { flex: 1; position: relative; width: 100%; min-height: 0; }

    /* Table System */
    .table-card { background: white; border-radius: 20px; border: 4px solid var(--p-dark); overflow: hidden; }
    .table-responsive { width: 100%; overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; min-width: 1000px; }
    th { padding: 15px; text-align: left; background: var(--p-dark); color: white; font-size: 0.75rem; font-weight: 800; }
    td { padding: 12px 15px; border-bottom: 2px solid #f1f5f9; font-size: 13px; font-weight: 700; }

    .row-stuck { background-color: #fff1f2 !important; border-left: 8px solid var(--p-danger) !important; }
    .row-complain { background-color: #fffbeb !important; border-left: 8px solid var(--p-warning) !important; }

    .badge-status { padding: 4px 8px; border-radius: 6px; font-size: 9px; font-weight: 900; border: 2px solid var(--p-dark); display: inline-block; }
    .bg-new { background: var(--p-sky); }
    .bg-repair { background: var(--p-warning); }
    .bg-done { background: var(--p-success); }
    .bg-cancel { background: var(--p-danger); color: white; }

    /* Modal System - High Z-Index */
    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.8); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; z-index: 10000; padding: 20px; }
    .modal-box { 
        background: white; width: 100%; max-width: 800px; border: 5px solid var(--p-dark); 
        border-radius: 25px; padding: 30px; max-height: 90vh; overflow-y: auto; 
        box-shadow: 15px 15px 0px rgba(0,0,0,1); position: relative;
    }

    .input-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
    .inp { 
        width: 100%; padding: 12px; border: 2.5px solid var(--p-dark); 
        border-radius: 12px; font-weight: 700; font-size: 14px; background: #fff;
    }
    .label-txt { font-weight: 800; font-size: 11px; margin-bottom: 5px; display: block; color: #475569; }

    .labor-sync-box { 
        grid-column: span 2; background: #f0fdf4; padding: 15px; 
        border: 3px dashed #16a34a; border-radius: 15px; margin: 10px 0;
    }
</style>

<div x-data="fizaHandler" x-init="init({{ $jobs->toJson() }}, {{ $brands->toJson() }}, {{ $labors->toJson() }}, {{ $technicians->toJson() }})" x-cloak class="fiza-container">
    
    <div class="dashboard-header">
        <div class="brand-title">
            <h1>FIZACORE <span style="color:var(--p-brand)">PRO</span></h1>
            <p>Monitoring Center — Versi Stabil 2026 🔥</p>
        </div>
        <button @click="openModal()" class="btn-add-modern">+ TAMBAH JOB BARU</button>
    </div>

    {{-- FILTER SECTION --}}
    <div class="filter-card">
        <div class="filter-grid">
            <div><label class="label-txt">CARI DATA</label><input type="text" x-model="filters.search" class="inp" placeholder="Nama/ID..."></div>
            <div>
                <label class="label-txt">BRAND</label>
                <select x-model="filters.brand" class="inp">
                    <option value="">SEMUA</option>
                    <template x-for="b in listBrands"><option :value="b.name" x-text="b.name"></option></template>
                </select>
            </div>
            <div>
                <label class="label-txt">TEKNISI</label>
                <select x-model="filters.technician" class="inp">
                    <option value="">SEMUA</option>
                    <template x-for="t in listTech"><option :value="t.name" x-text="t.name"></option></template>
                </select>
            </div>
            <div><label class="label-txt">DARI</label><input type="date" x-model="filters.startDate" class="inp"></div>
            <div><label class="label-txt">SAMPAI</label><input type="date" x-model="filters.endDate" class="inp"></div>
            <button @click="resetFilters()" style="background:var(--p-dark); color:white; padding:12px; border-radius:10px; font-weight:900; border:none; cursor:pointer;">RESET</button>
        </div>
    </div>

    {{-- CHARTS --}}
    <div class="charts-grid">
        <div class="chart-card"><h3>STATUS</h3><div class="chart-wrapper"><canvas id="chartStatus"></canvas></div></div>
        <div class="chart-card"><h3>TOP BRAND</h3><div class="chart-wrapper"><canvas id="chartBrand"></canvas></div></div>
        <div class="chart-card"><h3>LEADERBOARD</h3><div class="chart-wrapper"><canvas id="chartTech"></canvas></div></div>
    </div>

    {{-- TABLE --}}
    <div class="table-card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 40px">#</th>
                        <th>STATUS</th>
                        <th>JOB ID & TEKNISI</th>
                        <th>CUSTOMER</th>
                        <th>UNIT DETAIL</th>
                        <th>HARGA TEKNISI (RP)</th>
                        <th style="text-align:center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(job, index) in paginatedJobs" :key="job.id">
                        <tr :class="job.is_complain === 'iya' ? 'row-complain' : (isStuck(job) ? 'row-stuck' : '')">
                            <td x-text="((currentPage - 1) * pageSize) + index + 1"></td>
                            <td><span :class="getStatusClass(job.status)" class="badge-status" x-text="job.status"></span></td>
                            <td>
                                <div style="font-weight:900; font-size: 1rem;" x-text="job.jobId"></div>
                                <div style="font-size:10px; color: var(--p-brand); text-transform:uppercase;" x-text="job.technician"></div>
                            </td>
                            <td><div x-text="job.customer"></div><div style="font-size:9px; opacity: 0.6" x-text="job.date_input"></div></td>
                            <td><div x-text="job.brand"></div><div style="font-size:10px; color:#64748b" x-text="job.unit_category"></div></td>
                            <td><div style="font-weight:900; color:var(--p-brand); font-size:15px;" x-text="formatRupiah(job.price_technician)"></div></td>
                            <td style="text-align:center">
                                <div style="display:flex; gap:8px; justify-content:center;">
                                    <button @click="editJob(job)" style="padding:6px 12px; border:2.5px solid #000; border-radius:8px; font-weight:800; cursor:pointer; background:white;">EDIT</button>
                                    <button @click="deleteJob(job.id)" style="padding:6px 12px; border:2.5px solid #000; background:var(--p-danger); color:white; border-radius:8px; font-weight:800; cursor:pointer;">X</button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL INPUT --}}
    <div x-show="showModal" class="modal-overlay" x-transition x-cloak>
        <div class="modal-box" @click.away="showModal = false">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h2 style="margin:0; font-weight:900; letter-spacing:-1px;" x-text="form.id ? 'UPDATE JOB' : 'DATA JOB BARU'"></h2>
                <button @click="showModal = false" style="background:none; border:none; font-size:24px; font-weight:900; cursor:pointer;">×</button>
            </div>

            <div class="input-grid">
                <div><label class="label-txt">STATUS</label>
                    <select x-model="form.status" class="inp">
                        <option value="NEW">NEW</option><option value="REPAIR">REPAIR</option><option value="ORDER">ORDER</option>
                        <option value="DONE">DONE</option><option value="CANCEL">CANCEL</option>
                    </select>
                </div>
                <div><label class="label-txt">JOB ID</label><input type="text" x-model="form.jobId" class="inp"></div>
                
                <div><label class="label-txt">TEKNISI</label>
                    <select x-model="form.technician" class="inp">
                        <template x-for="t in listTech"><option :value="t.name" x-text="t.name"></option></template>
                    </select>
                </div>
                <div><label class="label-txt">GARANSI</label>
                    <select x-model="form.warranty_status" class="inp"><option value="WARRANTY">WARRANTY</option><option value="OUT WARRANTY">OUT WARRANTY</option></select>
                </div>

                <div style="grid-column: span 2;"><label class="label-txt">NAMA CUSTOMER</label><input type="text" x-model="form.customer" class="inp"></div>
                
                <div><label class="label-txt">BRAND</label>
                    <select x-model="form.brand" @change="resetUnit()" class="inp">
                        <option value="">-- PILIH --</option>
                        <template x-for="b in listBrands"><option :value="b.name" x-text="b.name"></option></template>
                    </select>
                </div>
                <div><label class="label-txt">KATEGORI UNIT</label>
                    <select x-model="form.unit_category" class="inp">
                        <option value="">-- PILIH --</option>
                        <template x-for="u in availableCategories"><option :value="u" x-text="u"></option></template>
                    </select>
                </div>

                <div class="labor-sync-box">
                    <label class="label-txt">DATA KATALOG LABOR (AMBIL OTOMATIS)</label>
                    <select x-model="form.selected_labor_id" @change="syncLabor()" class="inp" style="background:#fff">
                        <option value="">-- PILIH DARI KATALOG --</option>
                        <template x-for="l in availableLabors" :key="l.id">
                            <option :value="l.id" x-text="`${l.unit_type || ''} | ${l.job_level}`"></option>
                        </template>
                    </select>
                </div>

                <div style="grid-column: span 2;"><label class="label-txt">DETAIL PENGERJAAN</label><input type="text" x-model="form.pengerjaan" class="inp"></div>
                
                <div><label class="label-txt">HARGA KLAIM BRAND (Rp)</label><input type="number" x-model.number="form.price_brand" class="inp"></div>
                <div><label class="label-txt" style="color:var(--p-brand)">HARGA TEKNISI (Rp)</label><input type="number" x-model.number="form.price_technician" class="inp" style="border-color:var(--p-brand)"></div>
                
                <div><label class="label-txt">TANGGAL INPUT</label><input type="date" x-model="form.date_input" class="inp"></div>
                <div><label class="label-txt">TRANSPORT (Rp)</label><input type="number" x-model.number="form.transport" class="inp"></div>
            </div>

            <div style="margin-top:30px; display:flex; gap:15px">
                <button @click="showModal = false" style="flex:1; padding:15px; border-radius:15px; border:3px solid #000; font-weight:900; cursor:pointer;">BATAL</button>
                <button @click="saveJob()" style="flex:2; padding:15px; border-radius:15px; border:3px solid #000; background:var(--p-success); color:black; font-weight:900; box-shadow: 6px 6px 0px #000; cursor:pointer;">SIMPAN DATA 🚀</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('fizaHandler', () => ({
        jobs: [], listBrands: [], listLabors: [], listTech: [], showModal: false,
        charts: { chartStatus: null, chartBrand: null, chartTech: null },
        filters: { search: '', brand: '', technician: '', startDate: '', endDate: '' },
        form: { 
            id: null, jobId: '', technician: '', customer: '', brand: '', 
            unit_category: '', pengerjaan: '', warranty_status: 'WARRANTY', 
            price_brand: 0, price_technician: 0, transport: 0, 
            date_input: '', status: 'NEW', is_complain: 'tidak', selected_labor_id: '' 
        },
        currentPage: 1, pageSize: 10,

        init(j, b, l, t) { 
            this.jobs = (j || []).map(item => ({ ...item, price_technician: Number(item.price_technician) || 0 }));
            this.listBrands = b || []; this.listLabors = l || []; this.listTech = t || [];
            this.$nextTick(() => { this.updateCharts(); });
            this.$watch('filters', () => { this.updateCharts(); this.currentPage = 1; }, { deep: true });
        },

        formatRupiah(n) { 
            return 'Rp ' + (Number(n) || 0).toLocaleString('id-ID');
        },

        get filteredJobs() {
            return this.jobs.filter(job => {
                const s = (this.filters.search || '').toLowerCase();
                const mS = (job.jobId || '').toLowerCase().includes(s) || (job.customer || '').toLowerCase().includes(s);
                const mB = !this.filters.brand || job.brand === this.filters.brand;
                const mT = !this.filters.technician || job.technician === this.filters.technician;
                return mS && mB && mT;
            }).sort((a,b) => new Date(b.date_input) - new Date(a.date_input));
        },

        get paginatedJobs() { 
            const s = (this.currentPage - 1) * this.pageSize; 
            return this.filteredJobs.slice(s, s + this.pageSize); 
        },

        get availableCategories() { 
            if (!this.form.brand) return [];
            return [...new Set(this.listLabors.filter(l => l.brand === this.form.brand).map(l => l.unit_category))]; 
        },

        get availableLabors() { 
            if (!this.form.brand) return [];
            return this.listLabors.filter(l => l.brand === this.form.brand); 
        },

        syncLabor() {
            const labor = this.listLabors.find(l => l.id == this.form.selected_labor_id);
            if(labor) { 
                this.form.price_brand = Number(labor.price_brand) || 0; 
                this.form.price_technician = Number(labor.price_technician) || 0; 
                this.form.unit_category = labor.unit_category;
                this.form.pengerjaan = `${labor.unit_type || ''} (${labor.job_level})`;
            }
        },

        openModal() {
            this.form = { 
                id: null, jobId: 'JOB-' + Date.now().toString().slice(-4), 
                technician: this.listTech[0]?.name || '', customer: '', brand: '', 
                unit_category: '', pengerjaan: '', warranty_status: 'WARRANTY', 
                price_brand: 0, price_technician: 0, transport: 0, 
                date_input: new Date().toISOString().split('T')[0], status: 'NEW', 
                is_complain: 'tidak', selected_labor_id: '' 
            };
            this.showModal = true;
        },

        editJob(j) { 
            this.form = { ...j, price_technician: Number(j.price_technician) }; 
            this.showModal = true; 
        },

        async saveJob() {
            if (!this.form.customer || !this.form.jobId) {
                alert("Mohon isi Nama Customer dan Job ID!");
                return;
            }
            try {
                const response = await fetch("{{ route('jobs.storeOrUpdate') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify(this.form)
                });
                const result = await response.json();
                if (response.ok && result.success) {
                    window.location.reload();
                } else {
                    alert("Gagal Simpan: " + (result.message || "Terjadi kesalahan"));
                }
            } catch (err) {
                alert("Sistem Error! Cek koneksi.");
            }
        },

        // INI FUNGSI HAPUS YANG TADI HILANG
        async deleteJob(id) {
            if (!id) return;
            if (!confirm("Apakah Anda yakin ingin menghapus data ini secara permanen?")) return;

            try {
                const response = await fetch(`/jobs/${id}`, {
                    method: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Accept": "application/json"
                    }
                });

                const result = await response.json();
                if (response.ok && result.success) {
                    window.location.reload();
                } else {
                    alert("Gagal Hapus: " + result.message);
                }
            } catch (err) {
                alert("Koneksi gagal saat mencoba menghapus data.");
            }
        },

        updateCharts() {
            const current = this.filteredJobs;
            const stats = { 'NEW': 0, 'REPAIR': 0, 'ORDER': 0, 'DONE': 0, 'CANCEL': 0 };
            current.forEach(j => { if(stats[j.status] !== undefined) stats[j.status]++; });

            const brandCounts = {};
            current.forEach(j => { brandCounts[j.brand] = (brandCounts[j.brand] || 0) + 1; });

            const techCounts = {};
            current.forEach(j => { techCounts[j.technician] = (techCounts[j.technician] || 0) + 1; });

            const colors = [this.getVar('--p-sky'), this.getVar('--p-warning'), '#f59e0b', this.getVar('--p-success'), this.getVar('--p-danger')];
            
            this.renderChart('chartStatus', 'doughnut', Object.keys(stats), Object.values(stats), colors);
            this.renderChart('chartBrand', 'bar', Object.keys(brandCounts), Object.values(brandCounts), '#000');
            this.renderChart('chartTech', 'bar', Object.keys(techCounts), Object.values(techCounts), this.getVar('--p-sky'), { indexAxis: 'y' });
        },

        getVar(name) { return getComputedStyle(document.documentElement).getPropertyValue(name).trim() || '#ccc'; },

        renderChart(id, type, labels, data, bg, extra = {}) {
            const ctx = document.getElementById(id);
            if (!ctx) return;
            if (this.charts[id]) this.charts[id].destroy();
            this.charts[id] = new Chart(ctx, {
                type, 
                data: { labels, datasets: [{ label: 'Total', data, backgroundColor: bg, borderColor: '#000', borderWidth: 2 }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: type==='doughnut', position: 'bottom' } }, ...extra }
            });
        },

        getStatusClass(s) { const c = { 'NEW': 'bg-new', 'REPAIR': 'bg-repair', 'DONE': 'bg-done', 'CANCEL': 'bg-cancel' }; return c[s] || 'bg-new'; },
        isStuck(j) { return !['DONE', 'CANCEL'].includes(j.status) && (Math.floor(Math.abs(new Date() - new Date(j.date_input)) / 86400000) >= 3); },
        resetUnit() { this.form.unit_category = ''; this.form.selected_labor_id = ''; },
        resetFilters() { this.filters = { search: '', brand: '', technician: '', startDate: '', endDate: '' }; }
    }));
});
</script>
@endpush
@endsection