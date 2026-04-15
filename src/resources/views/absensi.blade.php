@extends('layouts.app')

@section('title', 'Absensi Visual — FizaCore Pro')

@section('content')
<style>
    :root { 
        --p-brand: #6366f1; 
        --p-dark: #000000; 
        --p-success: #00ff88;
        --p-bg: #f0f2f5;
        --p-warning: #fbbf24;
        --p-danger: #ff4d4d;
    }

    /* CONTAINER UTAMA */
    .fiza-container { 
        padding: 15px; 
        max-width: 1500px; 
        margin: 0 auto; 
        font-family: 'Plus Jakarta Sans', sans-serif; 
        color: var(--p-dark); 
    }
    
    /* GRID SISTEM: Default 1 Kolom (Mobile First) */
    .main-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
    }

    /* PANEL NEO-BRUTALISM */
    .panel-neo { 
        background: white; 
        border: 4px solid var(--p-dark); 
        border-radius: 20px; 
        box-shadow: 6px 6px 0px var(--p-dark); 
        overflow: hidden; 
        margin-bottom: 20px; 
    }
    .panel-head { 
        padding: 15px 20px; 
        border-bottom: 4px solid var(--p-dark); 
        background: #f8fafc; 
        display: flex; 
        justify-content: space-between; 
        align-items: center;
    }
    .panel-head h3 { margin: 0; font-weight: 900; text-transform: uppercase; font-size: 16px; letter-spacing: -0.5px; }

    /* FILTER BAR RESPONSIVE */
    .filter-bar {
        background: #f1f5f9; 
        padding: 15px; 
        border-bottom: 4px solid var(--p-dark);
        display: flex; 
        flex-direction: column; /* Default HP: Susun ke bawah */
        gap: 12px;
    }

    /* INPUT & BUTTONS */
    .fiza-input { 
        padding: 12px; border: 3px solid var(--p-dark); border-radius: 12px; 
        font-weight: 700; background: #fff; font-family: inherit; width: 100%;
    }
    .btn-fiza {
        width: 100%; padding: 16px; border: 3px solid var(--p-dark); border-radius: 12px;
        font-weight: 900; text-transform: uppercase; cursor: pointer; transition: 0.1s;
        box-shadow: 4px 4px 0px var(--p-dark);
        display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .btn-fiza:active { transform: translate(2px, 2px); box-shadow: 1px 1px 0px var(--p-dark); }
    .btn-capture { background: var(--p-brand); color: white; }
    .btn-submit { background: var(--p-success); color: black; margin-top: 10px; }
    .btn-filter { background: var(--p-dark); color: white; }

    /* CAMERA & PREVIEW */
    .camera-wrapper {
        width: 100%; aspect-ratio: 1/1; background: var(--p-dark);
        border: 4px solid var(--p-dark); border-radius: 20px;
        position: relative; overflow: hidden; margin-bottom: 15px;
    }
    #videoFeed, .photo-preview { width: 100%; height: 100%; object-fit: cover; }

    /* GRID RIWAYAT */
    .log-grid {
        display: grid; 
        grid-template-columns: repeat(2, 1fr); /* Default HP: 2 kolom foto */
        gap: 12px; 
        padding: 15px;
    }
    .log-item { border: 3px solid #000; border-radius: 15px; overflow: hidden; background: white; }
    .status-badge { font-size: 8px; font-weight: 900; padding: 2px 6px; border-radius: 4px; border: 1px solid #000; display: inline-block; }

    /* TABLE REKAP (RESPONSIVE SCROLL) */
    .rekap-wrapper { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .rekap-table { width: 100%; border-collapse: collapse; min-width: 500px; }
    .rekap-table th { background: #f1f5f9; padding: 12px; text-align: left; border-bottom: 4px solid #000; font-weight: 900; text-transform: uppercase; font-size: 11px; }
    .rekap-table td { padding: 12px; border-bottom: 2px solid #eee; font-weight: 800; text-transform: uppercase; font-size: 13px; }

    /* MEDIA QUERIES (DESKTOP / LAPTOP) */
    @media (min-width: 1024px) {
        .main-grid { grid-template-columns: 1fr 400px; } /* 2 Kolom di Desktop */
        .filter-bar { flex-direction: row; align-items: center; } /* Filter Sejajar */
        .log-grid { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); } /* Foto lebih banyak ke samping */
        .panel-neo { box-shadow: 10px 10px 0px var(--p-dark); }
        .panel-head h3 { font-size: 18px; }
    }

    [x-cloak] { display: none !important; }
</style>

<div class="fiza-container" x-data="absensiManager()">
    
    <div class="main-grid">
        
        <div class="panel-neo" style="order: 2; @media (min-width: 1024px) { order: 1; }">
            <div class="panel-head">
                <h3>LOG PRESENSI</h3>
                <div style="font-weight: 900; font-size: 10px; background: #000; color: #fff; padding: 4px 10px; border-radius: 50px;">
                    {{ $attendances->count() }} DATA
                </div>
            </div>

            <form action="{{ route('absensi.index') }}" method="GET" class="filter-bar">
                <div style="display:flex; align-items:center; gap:8px; flex: 1;">
                    <label style="font-size:10px; font-weight:900;">DARI:</label>
                    <input type="date" name="from" value="{{ $from }}" class="fiza-input">
                </div>
                <div style="display:flex; align-items:center; gap:8px; flex: 1;">
                    <label style="font-size:10px; font-weight:900;">SAMPAI:</label>
                    <input type="date" name="to" value="{{ $to }}" class="fiza-input">
                </div>
                <button type="submit" class="btn-fiza btn-filter" style="width: auto; padding: 10px 20px;">TELUSURI</button>
            </form>
            
            <div class="log-grid">
                @forelse($attendances as $row)
                <div class="log-item">
                    @if($row->photo_path)
                        <img src="{{ asset('storage/' . $row->photo_path) }}" style="width: 100%; aspect-ratio: 1/1; object-fit: cover; border-bottom: 3px solid #000;">
                    @else
                        <div style="width: 100%; aspect-ratio: 1/1; background: #fff9db; display: flex; align-items: center; justify-content: center; border-bottom: 3px solid #000; font-size: 30px;">📝</div>
                    @endif
                    <div style="padding: 8px;">
                        <div style="font-weight: 900; font-size: 10px; text-transform: uppercase; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $row->technician->name }}
                        </div>
                        <div style="font-size: 9px; font-weight: 700; color: #64748b;">
                            {{ $row->check_in->format('d/m H:i') }}
                        </div>
                        <span class="status-badge" style="background: {{ $row->status == 'HADIR' ? 'var(--p-success)' : 'var(--p-warning)' }}">
                            {{ $row->status }}
                        </span>
                    </div>
                </div>
                @empty
                <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px; font-weight: 900; color: #cbd5e1;">KOSONG 🗿</div>
                @endforelse
            </div>
        </div>

        <aside style="order: 1; @media (min-width: 1024px) { order: 2; }">
            <div class="panel-neo" style="border-color: var(--p-brand);">
                <div class="panel-head" style="background: var(--p-brand); color: white;">
                    <h3 style="color: white;">INPUT PRESENSI</h3>
                </div>
                
                <div style="padding: 20px;">
                    <form action="{{ route('absensi.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="photo" :value="imageStream">

                        <div x-show="status === 'HADIR'" x-transition x-cloak>
                            <div class="camera-wrapper">
                                <video id="videoFeed" autoplay playsinline x-show="!imageStream"></video>
                                <canvas id="photoCanvas" style="display:none;"></canvas>
                                <img :src="imageStream" x-show="imageStream" class="photo-preview" x-cloak>
                            </div>

                            <button x-show="!imageStream" type="button" @click="capturePhoto()" class="btn-fiza btn-capture">AMBIL FOTO</button>
                            <button x-show="imageStream" type="button" @click="resetCamera()" class="btn-fiza" style="background:var(--p-danger); color:white; margin-bottom: 15px;">FOTO ULANG</button>
                        </div>

                        <div x-show="status === 'IZIN'" x-transition x-cloak 
                             style="background: #fff9db; padding: 15px; border: 3px dashed var(--p-warning); border-radius: 12px; margin-bottom: 15px; text-align: center; font-weight: 900; font-size: 12px;">
                            STATUS IZIN: FOTO TIDAK WAJIB 📝
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="font-size: 10px; font-weight: 900; margin-bottom: 4px; display: block;">PILIH TEKNISI</label>
                            <select name="technician_id" class="fiza-input" required>
                                <option value="">-- TEKNISI --</option>
                                @foreach($technicians as $tech)
                                    <option value="{{ $tech->id }}">{{ $tech->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label style="font-size: 10px; font-weight: 900; margin-bottom: 4px; display: block;">STATUS</label>
                            <select name="status" x-model="status" @change="handleStatusChange()" class="fiza-input" required>
                                <option value="HADIR">HADIR</option>
                                <option value="IZIN">IZIN / SAKIT</option>
                            </select>
                        </div>

                        <button type="submit" class="btn-fiza btn-submit" 
                                :disabled="status === 'HADIR' && !imageStream"
                                :style="status === 'HADIR' && !imageStream ? 'opacity: 0.4;' : ''">
                            SIMPAN DATA
                        </button>
                    </form>
                </div>
            </div>
        </aside>
    </div>

    <div class="panel-neo">
        <div class="panel-head" style="background: #000; color: #fff;">
            <h3 style="color: #fff;">REKAP PERIODE ({{ \Carbon\Carbon::parse($from)->format('d/m/y') }} - {{ \Carbon\Carbon::parse($to)->format('d/m/y') }})</h3>
        </div>
        <div class="rekap-wrapper">
            <table class="rekap-table">
                <thead>
                    <tr>
                        <th>Teknisi</th>
                        <th style="text-align: center; background: #00ff8822;">Hadir</th>
                        <th style="text-align: center; background: #fbbf2422;">Izin</th>
                        <th style="text-align: center; background: #f1f5f9;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($technicians as $tech)
                        @php
                            $cHadir = $attendances->where('technician_id', $tech->id)->where('status', 'HADIR')->count();
                            $cIzin = $attendances->where('technician_id', $tech->id)->where('status', 'IZIN')->count();
                        @endphp
                        <tr>
                            <td>{{ $tech->name }}</td>
                            <td style="text-align: center; color: #059669;">{{ $cHadir }}</td>
                            <td style="text-align: center; color: #d97706;">{{ $cIzin }}</td>
                            <td style="text-align: center; background: #f8fafc;">{{ $cHadir + $cIzin }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function absensiManager() {
    return {
        imageStream: null,
        video: null,
        stream: null,
        status: 'HADIR',

        init() { this.setupCamera(); },

        handleStatusChange() {
            if (this.status === 'HADIR') { this.$nextTick(() => this.setupCamera()); } 
            else { this.stopCamera(); this.imageStream = null; }
        },

        async setupCamera() {
            this.video = document.getElementById('videoFeed');
            if (!this.video) return;
            try {
                this.stream = await navigator.mediaDevices.getUserMedia({ 
                    video: { facingMode: "user", width: 640, height: 640 }, 
                    audio: false 
                });
                this.video.srcObject = this.stream;
            } catch (err) { console.error("Camera error:", err); }
        },

        capturePhoto() {
            const canvas = document.getElementById('photoCanvas');
            canvas.width = this.video.videoWidth;
            canvas.height = this.video.videoHeight;
            canvas.getContext('2d').drawImage(this.video, 0, 0);
            this.imageStream = canvas.toDataURL('image/jpeg', 0.8);
            this.stopCamera();
        },

        stopCamera() {
            if (this.stream) {
                this.stream.getTracks().forEach(track => track.stop());
                this.stream = null;
            }
        },

        resetCamera() {
            this.imageStream = null;
            this.$nextTick(() => this.setupCamera());
        }
    }
}
</script>
@endsection