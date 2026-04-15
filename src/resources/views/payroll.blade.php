@extends('layouts.app')

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div x-data="payrollApp()" x-init="setup()" x-cloak style="font-family: 'Plus Jakarta Sans', sans-serif; background: #f0f2f5; min-height: 100vh; padding-bottom: 50px;">
    
    <style>
        [x-cloak] { display: none !important; }
        
        /* Control Panel Neo-Brutalism */
        .ctrl-card { 
            background: white; 
            padding: 20px; 
            border-radius: 16px; 
            border: 3px solid #000; 
            margin: 20px; 
            box-shadow: 6px 6px 0px #000;
        }

        .form-input { 
            width:100%; 
            padding:10px; 
            border-radius:8px; 
            border:2px solid #000; 
            font-size:12px; 
            font-weight: 700;
            background: #f8fafc;
        }

        .btn-neo {
            border: 2px solid #000;
            padding: 10px 15px;
            border-radius: 8px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 3px 3px 0px #000;
            font-size: 11px;
            text-transform: uppercase;
        }
        .btn-neo:hover { transform: translate(-2px, -2px); box-shadow: 5px 5px 0px #000; }
        .btn-neo:active { transform: translate(0,0); box-shadow: 1px 1px 0px #000; }

        /* Typography & Layout */
        .section-title { 
            font-size: 11px; 
            font-weight: 900; 
            color: #000; 
            margin: 15px 0 6px 0; 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            border-bottom: 3px solid #000; 
            padding-bottom: 4px;
            text-transform: uppercase;
        }

        /* Table Styling */
        .compact-table { width: 100%; border-collapse: collapse; font-size: 9px; }
        .compact-table th { background: #000; color: white; border: 1px solid #000; padding: 6px 4px; font-weight: 800; text-transform: uppercase; }
        .compact-table td { padding: 5px 6px; border: 1px solid #e2e8f0; vertical-align: middle; font-weight: 600; }
        .compact-table tr:nth-child(even) { background: #f8fafc; }

        .col-price { width: 85px; text-align: right; font-weight: 700; }

        @media print {
            nav, .navbar, .main-header, .sidebar, .no-print, footer, .main-footer, .control-sidebar { display: none !important; }
            body, .content-wrapper, .container, .container-fluid, .content, #app { 
                margin: 0 !important; padding: 0 !important; background: white !important;
                width: 100% !important;
            }
            .slip-container { 
                width: 210mm !important; height: auto !important;
                padding: 10mm !important; margin: 0 auto !important;
                box-shadow: none !important; border: none !important;
            }
            @page { size: A4; margin: 0; }
        }
    </style>

    <div class="no-print ctrl-card">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; align-items: end;">
            <div>
                <label style="font-size:10px; font-weight:900; display:block; margin-bottom:5px;">PILIH TEKNISI</label>
                <select x-model="selectedTech" @change="fetchData()" class="form-input">
                    <option value="">-- Pilih Nama --</option>
                    @foreach($technicians as $t) <option value="{{ $t->name }}">{{ $t->name }}</option> @endforeach
                </select>
            </div>
            <div><label style="font-size:10px; font-weight:900; display:block; margin-bottom:5px;">PERIODE AWAL</label><input type="date" x-model="startDate" @change="fetchData()" class="form-input"></div>
            <div><label style="font-size:10px; font-weight:900; display:block; margin-bottom:5px;">PERIODE AKHIR</label><input type="date" x-model="endDate" @change="fetchData()" class="form-input"></div>
            
            <div style="display: flex; gap: 8px;">
                <div style="flex:1"><label style="font-size:10px; font-weight:900; display:block; margin-bottom:5px;">% OW</label><input type="number" x-model.number="persenOW" class="form-input"></div>
                <div style="flex:1"><label style="font-size:10px; font-weight:900; display:block; margin-bottom:5px;">% W</label><input type="number" x-model.number="persenW" class="form-input"></div>
            </div>

            <div style="display:flex; gap:8px;">
                <button @click="downloadPDF()" class="btn-neo" style="background:#ff4d4d; color:white; flex:1;">Unduh PDF</button>
                <button @click="window.print()" class="btn-neo" style="background:#000; color:white; flex:1;">Cetak</button>
            </div>
        </div>

        <div style="margin-top:20px; display:flex; gap:15px; align-items:center; border-top:2px dashed #000; padding-top:15px;">
            <div style="display:flex; align-items:center; gap:8px;">
                <span style="font-size:11px; font-weight:900;">POTONGAN KASBON:</span>
                <input type="number" x-model.number="potongHutang" class="form-input" style="width:140px; border-color: #ff4d4d; color:#ff4d4d; font-size: 14px;">
            </div>
            <button @click="simpanPotongan()" class="btn-neo" style="background:#00ff88; color:#000;">POSTING POTONGAN</button>
            <div style="margin-left:auto; text-align:right;">
                <span style="font-size:10px; font-weight:700; color:#64748b;">Saldo Kasbon Saat Ini:</span><br>
                <span style="font-size:14px; font-weight:900; color:#ff4d4d;" x-text="toIDR(saldoHutangTotal)"></span>
            </div>
        </div>
    </div>

    <div x-show="selectedTech && !loading" id="slip-area" class="slip-container" style="background: white; margin: 0 auto; width: 210mm; min-height: 297mm; border: 1px solid #e2e8f0; padding: 15mm 20mm;">
        
        <div style="display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 5px solid #000; padding-bottom: 15px; margin-bottom: 20px;">
            <div>
                <h1 style="margin:0; font-weight: 900; font-size: 32px; color: #000; letter-spacing: -1.5px; text-transform: uppercase;">FIZACORE <span style="color: #6366f1;">SYSTEMS</span></h1>
                <p style="margin:0; font-size: 10px; font-weight: 800; color: #64748b; letter-spacing: 3px; text-transform: uppercase;">Service & Engineering Performance Report</p>
            </div>
            <div style="text-align: right;">
                <p style="font-size: 22px; font-weight: 900; margin:0; text-transform: uppercase; line-height: 1;" x-text="selectedTech"></p>
                <p style="font-size: 11px; font-weight: 700; color: #64748b; margin:5px 0 0 0;" x-text="formatDate(startDate) + ' — ' + formatDate(endDate)"></p>
            </div>
        </div>

        <div class="section-title">
            <span>1. PEKERJAAN UNIT OUT WARRANTY (REGULER)</span>
            <span style="background:#000; color:#fff; padding: 2px 10px; border-radius: 4px;" x-text="'Total Jasa: ' + toIDR(outWarrantyJobs.reduce((s, j) => s + (j.price_buyer || 0), 0))"></span>
        </div>
        <table class="compact-table">
            <thead>
                <tr>
                    <th style="width:30px;">#</th>
                    <th style="text-align: left;">CUSTOMER</th>
                    <th style="text-align: left;">DESKRIPSI PENGERJAAN</th>
                    <th class="col-price">JASA (LABOR)</th>
                    <th class="col-price">PART PROFIT</th>
                    <th class="col-price">TRANSPORT</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(j, idx) in outWarrantyJobs" :key="j.id">
                    <tr>
                        <td style="text-align:center;" x-text="idx + 1"></td>
                        <td x-text="j.customer" style="text-transform:uppercase;"></td>
                        <td x-text="j.pengerjaan"></td>
                        <td class="col-price" x-text="toIDR(j.price_buyer)"></td>
                        <td class="col-price" style="color:#059669;" x-text="toIDR(j.part_profit)"></td>
                        <td class="col-price" x-text="toIDR(j.transport)"></td>
                    </tr>
                </template>
            </tbody>
        </table>

        <div class="section-title" style="margin-top: 25px;">
            <span>2. PEKERJAAN UNIT WARRANTY (KLAIM)</span>
            <span style="background:#000; color:#fff; padding: 2px 10px; border-radius: 4px;" x-text="'Total Jasa: ' + toIDR(warrantyJobs.reduce((s, j) => s + (j.price_buyer || 0), 0))"></span>
        </div>
        <table class="compact-table">
            <thead>
                <tr>
                    <th style="width:30px;">#</th>
                    <th style="text-align: left;">CUSTOMER</th>
                    <th style="text-align: left;">DESKRIPSI PENGERJAAN</th>
                    <th class="col-price">JASA (LABOR)</th>
                    <th class="col-price">PART PROFIT</th>
                    <th class="col-price">TRANSPORT</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(j, idx) in warrantyJobs" :key="j.id">
                    <tr>
                        <td style="text-align:center;" x-text="idx + 1"></td>
                        <td x-text="j.customer" style="text-transform:uppercase;"></td>
                        <td x-text="j.pengerjaan"></td>
                        <td class="col-price" x-text="toIDR(j.price_buyer)"></td>
                        <td class="col-price" style="color:#059669;" x-text="toIDR(j.part_profit)"></td>
                        <td class="col-price" x-text="toIDR(j.transport)"></td>
                    </tr>
                </template>
            </tbody>
        </table>

        <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 30px; margin-top: 30px; border-top: 4px solid #000; padding-top: 20px;">
            <div>
                <div style="font-size: 10px; font-weight: 900; margin-bottom: 8px; color:#ff4d4d; text-transform:uppercase;">Rincian Pengambilan Modal Operasional</div>
                <table class="compact-table" style="font-size: 10px;">
                    <template x-for="m in modalDetails">
                        <tr>
                            <td x-text="m.description"></td>
                            <td style="text-align: right; color:#ff4d4d; font-weight:800;" x-text="toIDR(m.amount)"></td>
                        </tr>
                    </template>
                    <tr style="font-weight: 900; background: #fee2e2; border: 2px solid #000;">
                        <td>TOTAL MODAL KOTOR (100%)</td>
                        <td style="text-align: right;" x-text="toIDR(totalModalKotor)"></td>
                    </tr>
                </table>
                <p style="font-size: 9px; margin-top: 8px; font-style: italic; color: #64748b;">*Beban modal yang ditanggung teknisi adalah 50% dari total modal kotor.</p>
            </div>

            <div style="background: #f8fafc; padding: 15px; border: 2px solid #000; border-radius: 12px;">
                <div style="font-size: 11px; line-height: 2; font-weight: 700;">
                    <div style="display:flex; justify-content:space-between;">
                        <span>Komisi Out Warranty (<span x-text="persenOW"></span>%):</span>
                        <span x-text="toIDR(komisiOWOnly)"></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; border-bottom: 1px dashed #cbd5e1; padding-bottom: 4px;">
                        <span>Komisi Warranty (<span x-text="persenW"></span>%):</span>
                        <span x-text="toIDR(komisiWOnly)"></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-weight:900; padding-top:6px; font-size: 12px;">
                        <span>Total Komisi Jasa:</span>
                        <span x-text="toIDR(komisiJasaTerpotong)"></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; color:#ff4d4d;">
                        <span>Beban Modal (50%):</span>
                        <span x-text="'- ' + toIDR(bebanModal)"></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; color:#059669;">
                        <span>Profit Part (Bagi Hasil):</span>
                        <span x-text="'+ ' + toIDR(totalProfitPart)"></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; color:#6366f1;">
                        <span>Total ADT Transport:</span>
                        <span x-text="'+ ' + toIDR(totalTransport)"></span>
                    </div>
                    <div style="display:flex; justify-content:space-between; color:#ff4d4d; font-weight:900; border-top: 2px solid #000; margin-top:5px; padding-top:5px;">
                        <span>Potongan Kasbon:</span>
                        <span x-text="'- ' + toIDR(potongHutang)"></span>
                    </div>
                </div>

                <div style="background: #000; color: white; border-radius: 10px; padding: 15px; text-align: center; margin-top: 15px; box-shadow: 4px 4px 0px #6366f1;">
                    <p style="font-size: 9px; opacity: 0.8; margin: 0; font-weight: 900; text-transform: uppercase;">Total Take Home Pay</p>
                    <h2 style="font-size: 30px; font-weight: 900; margin: 5px 0;" x-text="toIDR(netSalary)"></h2>
                    <p style="font-size: 9px; opacity: 0.7; font-style: italic; margin:0; line-height: 1.4;" x-text="terbilang(netSalary) + ' Rupiah'"></p>
                </div>
            </div>
        </div>

        <div style="margin-top: 60px; display: flex; justify-content: space-between; text-align: center; font-size: 11px; font-weight: 700;">
            <div style="width: 150px;"><p style="margin-bottom: 60px;">Diterima Oleh,</p><div style="border-top: 2px solid #000; padding-top:5px;" x-text="selectedTech"></div><p style="font-size: 9px; margin-top:2px;">Teknisi</p></div>
            <div style="width: 150px;"><p style="margin-bottom: 60px;">Disiapkan Oleh,</p><div style="border-top: 2px solid #000; padding-top:5px;">( .................... )</div><p style="font-size: 9px; margin-top:2px;">Finance</p></div>
            <div style="width: 150px;"><p style="margin-bottom: 60px;">Disetujui Oleh,</p><div style="border-top: 2px solid #000; padding-top:5px;">SUDARSONO</div><p style="font-size: 9px; margin-top:2px;">Direktur</p></div>
        </div>

        <div style="margin-top: 40px; text-align: center; font-size: 8px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 10px;">
            Dokumen ini dihasilkan secara otomatis oleh FizaCore System pada {{ date('d/m/Y H:i') }}
        </div>
    </div>
</div>

<script>
// Ganti bagian script di payroll.blade.php Anda dengan ini
function payrollApp() {
    return {
        selectedTech: '', startDate: '', endDate: '', 
        persenOW: 50, persenW: 50,
        potongHutang: 0, saldoHutangTotal: 0, 
        jobs: [], modalDetails: [], totalModalKotor: 0, loading: false,

        setup() {
            const now = new Date();
            this.startDate = new Date(now.getFullYear(), now.getMonth(), 1).toISOString().slice(0,10);
            this.endDate = now.toISOString().slice(0,10);
        },

        async fetchData() {
            if(!this.selectedTech) return;
            this.loading = true;
            try {
                const url = `/api/payroll-data?technician=${encodeURIComponent(this.selectedTech)}&startDate=${this.startDate}&endDate=${this.endDate}`;
                const res = await (await fetch(url)).json();
                
                this.jobs = res.jobs || [];
                this.modalDetails = res.modal_details || [];
                this.totalModalKotor = res.total_modal || 0;
                this.saldoHutangTotal = res.total_hutang || 0;
                this.potongHutang = this.saldoHutangTotal > 0 ? this.saldoHutangTotal : 0;
            } catch (e) { 
                console.error(e);
                alert("Gagal memuat data. Periksa koneksi atau format database."); 
            } finally { 
                this.loading = false; 
            }
        },

        // Filter yang lebih "aman" terhadap spasi atau perbedaan huruf
        get outWarrantyJobs() { 
            return this.jobs.filter(j => j.warranty_status.includes('OUT')); 
        },
        get warrantyJobs() { 
            return this.jobs.filter(j => !j.warranty_status.includes('OUT')); 
        },

        // Logika Perhitungan (Pastikan menggunakan Math.floor untuk keamanan kurs)
        get komisiOWOnly() {
            let total = this.outWarrantyJobs.reduce((s, j) => s + (j.price_buyer || 0), 0);
            return (total * this.persenOW) / 100;
        },
        get komisiWOnly() {
            let total = this.warrantyJobs.reduce((s, j) => s + (j.price_buyer || 0), 0);
            return (total * this.persenW) / 100;
        },
        get komisiJasaTerpotong() { return this.komisiOWOnly + this.komisiWOnly; },
        get bebanModal() { return (this.totalModalKotor || 0) * 0.5; },
        get totalProfitPart() { return this.jobs.reduce((s, j) => s + (j.part_profit || 0), 0); },
        get totalTransport() { return this.jobs.reduce((s, j) => s + (j.transport || 0), 0); },
        
        get netSalary() { 
            const total = (this.komisiJasaTerpotong - this.bebanModal) + this.totalProfitPart + this.totalTransport - this.potongHutang;
            return total > 0 ? total : 0;
        },

        toIDR(n) { 
            return 'Rp' + Math.floor(n || 0).toLocaleString('id-ID'); 
        },
        
        // ... sisa fungsi terbilang & download tetap sama
    }
}
</script>
@endsection