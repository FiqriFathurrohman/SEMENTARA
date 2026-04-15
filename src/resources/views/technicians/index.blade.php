@extends('layouts.app')

@section('title', 'Data Teknisi - FizaCore')

@section('content')
<div x-data="{ showModal: false }" class="main-wrapper">
    
    <div class="header-flex">
        <div class="title-area">
            <div class="breadcrumb">HUMAN RESOURCES</div>
            <h1>Data Teknisi</h1>
            <p>Kelola profil, spesialisasi, dan informasi kontak seluruh personel lapangan.</p>
        </div>
        <button @click="showModal = true" class="btn-pro btn-add">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
            Tambah Teknisi
        </button>
    </div>

    @if(session('success'))
        <div class="alert-success">
            <span class="icon">✅</span>
            <div class="alert-content">
                <strong>Berhasil!</strong>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <div class="table-wrapper-pro">
        <div class="table-header-pro">
            <h3>Daftar Personel Aktif</h3>
            <div class="data-count">Total {{ $technicians->count() }} Teknisi</div>
        </div>
        
        <div class="overflow-x">
            <table>
                <thead>
                    <tr>
                        <th>KODE</th>
                        <th>NAMA TEKNISI</th>
                        <th>SPESIALISASI</th>
                        <th>WHATSAPP</th>
                        <th>REKENING</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($technicians as $tech)
                    <tr class="row-pro">
                        <td><span class="code-badge">{{ $tech->technician_code }}</span></td>
                        <td>
                            <div class="user-info">
                                <div class="avatar-sm">{{ substr($tech->name, 0, 1) }}</div>
                                <div class="user-details">
                                    <div class="name-text">{{ $tech->name }}</div>
                                    <div class="email-text">{{ $tech->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="spec-pill">{{ $tech->specialty ?? 'General' }}</span>
                        </td>
                        <td>
                            <a href="https://wa.me/{{ $tech->phone }}" target="_blank" class="wa-link">
                                🟢 {{ $tech->phone }}
                            </a>
                        </td>
                        <td class="bank-text">{{ $tech->bank_account ?? '-' }}</td>
                        <td class="text-center">
                            <form action="{{ route('technicians.delete', $tech->id) }}" method="POST" onsubmit="return confirm('Hapus data teknisi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete-pro">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="showModal" class="modal-backdrop" x-transition.opacity style="display:none;">
        <div @click.away="showModal = false" class="modal-window" x-transition.scale.origin.top>
            <div class="modal-header-pro">
                <div class="modal-icon bg-primary-soft">👤</div>
                <h2>Registrasi Teknisi</h2>
                <p>Lengkapi data di bawah untuk mendaftarkan teknisi baru.</p>
            </div>
            
            <form action="{{ route('technicians.store') }}" method="POST">
                @csrf
                <div class="modal-body-pro">
                    <div class="field-row">
                        <div class="field-group">
                            <label>KODE TEKNISI</label>
                            <input type="text" name="technician_code" placeholder="TGR-01" required>
                        </div>
                        <div class="field-group">
                            <label>SPESIALISASI</label>
                            <input type="text" name="specialty" placeholder="AC / TV">
                        </div>
                    </div>

                    <div class="field-group">
                        <label>NAMA LENGKAP</label>
                        <input type="text" name="name" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="field-row">
                        <div class="field-group">
                            <label>WHATSAPP (62...)</label>
                            <input type="text" name="phone" placeholder="62812..." required>
                        </div>
                        <div class="field-group">
                            <label>EMAIL</label>
                            <input type="email" name="email" placeholder="nama@fiza.com" required>
                        </div>
                    </div>

                    <div class="field-group">
                        <label>INFO REKENING (BANK & NO REK)</label>
                        <input type="text" name="bank_account" placeholder="BCA - 12345678 a/n Nama">
                    </div>
                </div>

                <div class="modal-footer-pro">
                    <button type="button" @click="showModal = false" class="btn-ghost">Batalkan</button>
                    <button type="submit" class="btn-submit-pro bg-primary">Simpan & Daftarkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --primary: #4f46e5;
        --success: #10b981;
        --danger: #ef4444;
        --slate-900: #0f172a;
        --slate-600: #475569;
        --slate-400: #94a3b8;
        --bg-body: #f8fafc;
    }

    .main-wrapper { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg-body); padding: 40px; color: var(--slate-900); }

    /* Header */
    .header-flex { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px; }
    .breadcrumb { font-size: 11px; font-weight: 800; color: var(--primary); letter-spacing: 1px; margin-bottom: 8px; }
    .title-area h1 { font-size: 2.5rem; font-weight: 800; letter-spacing: -1.5px; margin: 0; }
    .title-area p { color: var(--slate-600); margin: 5px 0 0 0; }

    .btn-pro { border: none; padding: 14px 24px; border-radius: 14px; font-weight: 700; cursor: pointer; transition: 0.3s; display: flex; align-items: center; gap: 10px; color: white; }
    .btn-add { background: var(--success); box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.2); }
    .btn-pro:hover { transform: translateY(-3px); opacity: 0.9; }

    /* Alert */
    .alert-success { background: #f0fdf4; border: 1.5px solid #bbf7d0; border-radius: 16px; padding: 16px 20px; display: flex; align-items: center; gap: 15px; margin-bottom: 30px; }
    .alert-content { display: flex; flex-direction: column; font-size: 14px; color: #15803d; }

    /* Table */
    .table-wrapper-pro { background: white; border-radius: 24px; border: 1px solid #edf2f7; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); overflow: hidden; }
    .table-header-pro { padding: 25px 30px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
    .table-header-pro h3 { margin: 0; font-weight: 800; }
    .data-count { font-size: 12px; color: var(--slate-600); background: #f1f5f9; padding: 4px 12px; border-radius: 8px; font-weight: 700; }

    table { width: 100%; border-collapse: collapse; }
    th { padding: 18px 30px; font-size: 11px; font-weight: 800; color: var(--slate-400); text-transform: uppercase; background: #fafbfc; text-align: left; }
    td { padding: 20px 30px; font-size: 14px; border-bottom: 1px solid #f1f5f9; }
    
    .row-pro:hover { background: #f8fafc; }
    .code-badge { background: #f1f5f9; padding: 4px 10px; border-radius: 8px; font-weight: 800; color: var(--slate-600); font-size: 12px; }

    .user-info { display: flex; align-items: center; gap: 12px; }
    .avatar-sm { width: 38px; height: 38px; background: #e0e7ff; color: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; }
    .name-text { font-weight: 800; color: var(--slate-900); }
    .email-text { font-size: 12px; color: var(--slate-400); }

    .spec-pill { background: #fdf2f8; color: #be185d; padding: 4px 12px; border-radius: 100px; font-size: 11px; font-weight: 700; }
    .wa-link { color: var(--success); text-decoration: none; font-weight: 700; }
    .bank-text { font-size: 13px; color: var(--slate-600); font-weight: 500; }

    .btn-delete-pro { background: #fff1f2; color: var(--danger); border: none; width: 34px; height: 34px; border-radius: 10px; cursor: pointer; transition: 0.3s; display: inline-flex; align-items: center; justify-content: center; }
    .btn-delete-pro:hover { background: var(--danger); color: white; }

    /* Modal */
    .modal-backdrop { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; z-index: 1000; padding: 20px; }
    .modal-window { background: white; border-radius: 30px; width: 100%; max-width: 500px; padding: 35px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); }
    .modal-header-pro { text-align: center; margin-bottom: 30px; }
    .modal-icon { width: 64px; height: 64px; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 28px; margin: 0 auto 15px auto; }
    .bg-primary-soft { background: #e0e7ff; border: 2px solid #c7d2fe; }

    .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
    .field-group { margin-bottom: 20px; text-align: left; }
    .field-group label { display: block; font-size: 11px; font-weight: 800; color: var(--slate-400); margin-bottom: 8px; letter-spacing: 0.5px; }
    .field-group input { width: 100%; padding: 14px 18px; border-radius: 14px; border: 2px solid #f1f5f9; background: #f8fafc; font-family: inherit; font-weight: 600; outline: none; transition: 0.3s; box-sizing: border-box; }
    .field-group input:focus { border-color: var(--primary); background: white; }

    .modal-footer-pro { display: flex; gap: 15px; margin-top: 15px; }
    .btn-submit-pro { flex: 2; padding: 16px; border: none; border-radius: 14px; color: white; font-weight: 800; cursor: pointer; }
    .btn-ghost { flex: 1; background: #f1f5f9; color: var(--slate-600); border: none; padding: 16px; border-radius: 14px; font-weight: 700; cursor: pointer; }
    .bg-primary { background: var(--primary); }

    .text-center { text-align: center; }
    .overflow-x { overflow-x: auto; }
</style>
@endsection