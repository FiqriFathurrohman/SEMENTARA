@extends('layouts.app')

@section('title', 'Manajemen Akun')

@section('content')
<div x-data="{ showModal: false }" style="padding: 30px; font-family: 'Plus Jakarta Sans', sans-serif;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="margin:0; font-size: 1.8rem; font-weight: 800; color: #1e293b;">👥 Manajemen Akun</h1>
            <p style="margin:5px 0 0 0; color:#64748b;">Kelola akses Admin dan Teknisi dalam satu panel.</p>
        </div>
        <button @click="showModal = true" style="background:#4f46e5; color:white; border:none; padding:12px 24px; border-radius:12px; font-weight:700; cursor:pointer; transition:0.3s; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.4);">
            + Tambah Pengguna
        </button>
    </div>

    @if(session('success'))
    <div style="background: #f0fdf4; color: #166534; padding: 15px; border-radius: 12px; margin-bottom: 20px; border: 1px solid #bbf7d0; font-weight: 600;">
        ✅ {{ session('success') }}
    </div>
    @endif

    <div style="background:white; border-radius:20px; border:1px solid #e2e8f0; overflow:hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <table style="width:100%; border-collapse:collapse; text-align:left;">
            <thead style="background:#f8fafc; border-bottom: 1px solid #e2e8f0;">
                <tr>
                    <th style="padding:18px 25px; font-size:0.75rem; color:#64748b; font-weight:800; text-transform:uppercase;">Nama Pengguna</th>
                    <th style="padding:18px 25px; font-size:0.75rem; color:#64748b; font-weight:800; text-transform:uppercase;">Email</th>
                    <th style="padding:18px 25px; font-size:0.75rem; color:#64748b; font-weight:800; text-transform:uppercase;">Role</th>
                    <th style="padding:18px 25px; font-size:0.75rem; color:#64748b; font-weight:800; text-transform:uppercase; text-align:center;">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr style="border-bottom: 1px solid #f1f5f9; transition: 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                    <td style="padding:18px 25px;">
                        <div style="font-weight:700; color:#1e293b; display: flex; align-items: center; gap: 10px;">
                            <div style="width: 32px; height: 32px; background: #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem;">{{ substr($user->name, 0, 1) }}</div>
                            {{ $user->name }}
                        </div>
                    </td>
                    <td style="padding:18px 25px; color:#64748b; font-weight:500;">{{ $user->email }}</td>
                    <td style="padding:18px 25px;">
                        <span style="padding:5px 12px; border-radius:8px; font-size:10px; font-weight:800; text-transform:uppercase; {{ $user->role == 'ADMIN' ? 'background:#fef3c7; color:#d97706;' : 'background:#eef2ff; color:#4f46e5;' }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td style="padding:18px 25px; text-align:center;">
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $user->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:#fee2e2; border:none; padding: 8px; border-radius: 8px; cursor:pointer; color: #ef4444; transition: 0.2s;">
                                🗑️ Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div x-show="showModal" style="position:fixed; inset:0; background:rgba(15, 23, 42, 0.5); backdrop-filter:blur(4px); display:flex; align-items:center; justify-content:center; z-index:9999;" x-cloak x-transition>
        <div @click.away="showModal = false" style="background:white; padding:35px; border-radius:24px; width:400px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h3 style="margin:0; font-size:1.4rem; font-weight:900; color:#1e293b;">Buat Akun</h3>
                <button @click="showModal = false" style="background:none; border:none; font-size: 1.5rem; cursor:pointer; color: #94a3b8;">&times;</button>
            </div>
            
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div style="margin-bottom:15px;">
                    <label style="font-size:11px; font-weight:800; color:#64748b; display:block; margin-bottom:5px;">NAMA LENGKAP</label>
                    <input type="text" name="name" required style="width:100%; padding:12px; border:2px solid #e2e8f0; border-radius:10px; outline:none; box-sizing:border-box;" placeholder="Contoh: Budi Santoso">
                </div>

                <div style="margin-bottom:15px;">
                    <label style="font-size:11px; font-weight:800; color:#64748b; display:block; margin-bottom:5px;">ALAMAT EMAIL</label>
                    <input type="email" name="email" required style="width:100%; padding:12px; border:2px solid #e2e8f0; border-radius:10px; outline:none; box-sizing:border-box;" placeholder="budi@fizacore.com">
                </div>

                <div style="margin-bottom:15px;">
                    <label style="font-size:11px; font-weight:800; color:#64748b; display:block; margin-bottom:5px;">PASSWORD</label>
                    <input type="password" name="password" required style="width:100%; padding:12px; border:2px solid #e2e8f0; border-radius:10px; outline:none; box-sizing:border-box;" placeholder="Minimal 8 karakter">
                </div>

                <div style="margin-bottom:25px;">
                    <label style="font-size:11px; font-weight:800; color:#64748b; display:block; margin-bottom:5px;">HAK AKSES (ROLE)</label>
                    <select name="role" style="width:100%; padding:12px; border:2px solid #e2e8f0; border-radius:10px; font-weight:700;">
                        <option value="TEKNISI">TEKNISI (Akses Terbatas)</option>
                        <option value="ADMIN">ADMIN (Akses Penuh)</option>
                    </select>
                </div>

                <button type="submit" style="width:100%; background:#4f46e5; color:white; border:none; padding:15px; border-radius:12px; font-weight:800; cursor:pointer; transition:0.3s;">
                    DAFTARKAN PENGGUNA
                </button>
            </form>
        </div>
    </div>
</div>
@endsection