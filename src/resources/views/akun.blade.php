@extends('layouts.app')

@section('title', 'Manajemen Akun')

@section('content')
<div x-data="{ 
    openModal: false, 
    openEdit: false,
    editData: { id: '', name: '', email: '', role: '', access: [] }
}">
    
    @if(session('success'))
        <div style="background: #4ade80; color: #000; padding: 15px; border: 4px solid #000; border-radius: 15px; margin-bottom: 20px; font-weight: 800; box-shadow: 5px 5px 0px #000;">
            {{ session('success') }}
        </div>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: #fff; padding: 25px; border: 4px solid var(--p-dark); border-radius: 20px; box-shadow: 8px 8px 0px var(--p-dark);">
        <div>
            <h1 style="margin: 0; font-weight: 900; font-size: 1.8rem;">USER <span style="color: var(--p-brand)">ACCESS</span></h1>
            <p style="margin: 5px 0 0 0; font-weight: 700; color: #64748b;">Kontrol penuh akun & hak akses sistem FIZACORE</p>
        </div>
        <button @click="openModal = true" class="btn-main">
            <i data-lucide="plus-circle"></i> <span>TAMBAH USER</span>
        </button>
    </div>

    <div style="background: #fff; border: 4px solid var(--p-dark); border-radius: 20px; box-shadow: 8px 8px 0px var(--p-dark); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background: var(--p-dark); color: #fff;">
                <tr>
                    <th style="padding: 15px; text-align: left;">USER</th>
                    <th style="padding: 15px; text-align: left;">ROLE</th>
                    <th style="padding: 15px; text-align: left;">AKSES HALAMAN</th>
                    <th style="padding: 15px; text-align: center;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr style="border-bottom: 2px solid #eee;">
                    <td style="padding: 15px;">
                        <div style="font-weight: 900;">{{ strtoupper($user->name) }}</div>
                        <div style="font-size: 0.8rem; color: #64748b;">{{ $user->email }}</div>
                    </td>
                    <td style="padding: 15px;">
                        @php $userRole = $user->getRoleNames()->first(); @endphp
                        <span class="badge {{ $userRole === 'super_admin' ? 'bg-admin' : 'bg-teknisi' }}">
                            {{ strtoupper($userRole ?? 'USER') }}
                        </span>
                    </td>
                    <td style="padding: 15px;">
                        <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                            @if($userRole === 'super_admin')
                                <span class="access-tag" style="background: #fef08a;">MASTER ACCESS</span>
                            @elseif($user->access)
                                @foreach($user->access as $acc)
                                    <span class="access-tag">{{ strtoupper($acc) }}</span>
                                @endforeach
                            @else
                                <span style="color: #cbd5e1; font-size: 0.7rem;">Tidak ada akses</span>
                            @endif
                        </div>
                    </td>
                    <td style="padding: 15px; text-align: center;">
                        <div style="display: flex; gap: 10px; justify-content: center; align-items: center;">
                            <button @click="
                                openEdit = true; 
                                editData = { 
                                    id: '{{ $user->id }}', 
                                    name: '{{ $user->name }}', 
                                    email: '{{ $user->email }}', 
                                    role: '{{ $userRole }}', 
                                    access: {{ json_encode($user->access ?? []) }} 
                                }" class="btn-edit">
                                <i data-lucide="edit-3"></i>
                            </button>

                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                @csrf @method('DELETE')
                                <button class="btn-del"><i data-lucide="trash-2"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div x-show="openModal" class="modal-overlay" x-cloak>
        <div @click.away="openModal = false" class="modal-content">
            <h2 class="modal-title">USER BARU</h2>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="form-group"><label>NAMA LENGKAP</label><input type="text" name="name" required></div>
                <div class="form-group"><label>EMAIL AKTIF</label><input type="email" name="email" required></div>
                <div class="form-group"><label>PASSWORD</label><input type="password" name="password" required></div>
                
                <div class="form-group" x-data="{ roleType: '' }">
                    <label>ROLE UTAMA</label>
                    <select name="role" x-model="roleType" required>
                        <option value="">Pilih Role...</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}">{{ strtoupper($role->name) }}</option>
                        @endforeach
                    </select>

                    <div x-show="roleType !== 'super_admin'" class="access-section">
                        <label>IZIN AKSES HALAMAN</label>
                        <div class="access-grid">
                            @foreach(['dashboard', 'finance', 'absensi', 'payroll', 'technicians', 'hutang', 'modal', 'authorized', 'nexus'] as $p)
                                <label class="check-item"><input type="checkbox" name="access[]" value="{{ $p }}"> {{ ucfirst($p) }}</label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn-save">SIMPAN DATA</button>
                    <button type="button" @click="openModal = false" class="btn-cancel">BATAL</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="openEdit" class="modal-overlay" x-cloak>
        <div @click.away="openEdit = false" class="modal-content">
            <h2 class="modal-title">EDIT AKSES USER</h2>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <input type="hidden" name="user_id" :value="editData.id">

                <div class="form-group"><label>NAMA LENGKAP</label><input type="text" name="name" x-model="editData.name" required></div>
                <div class="form-group"><label>EMAIL AKTIF</label><input type="email" name="email" x-model="editData.email" required></div>
                <div class="form-group"><label>PASSWORD (KOSONGKAN JIKA TIDAK DIGANTI)</label><input type="password" name="password"></div>
                
                <div class="form-group">
                    <label>ROLE UTAMA</label>
                    <select name="role" x-model="editData.role" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}">{{ strtoupper($role->name) }}</option>
                        @endforeach
                    </select>

                    <div x-show="editData.role !== 'super_admin'" class="access-section">
                        <label>IZIN AKSES HALAMAN</label>
                        <div class="access-grid">
                            @foreach(['dashboard', 'finance', 'absensi', 'payroll', 'technicians', 'hutang', 'modal', 'authorized', 'nexus'] as $p)
                                <label class="check-item">
                                    <input type="checkbox" name="access[]" value="{{ $p }}" :checked="editData.access.includes('{{ $p }}')"> 
                                    {{ ucfirst($p) }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn-save" style="background: #6366f1;">UPDATE DATA</button>
                    <button type="button" @click="openEdit = false" class="btn-cancel">BATAL</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 20px; }
    .modal-content { background: #fff; border: 4px solid var(--p-dark); border-radius: 24px; padding: 30px; width: 100%; max-width: 520px; box-shadow: 15px 15px 0px var(--p-dark); max-height: 85vh; overflow-y: auto; }
    .modal-title { margin-top: 0; font-weight: 900; border-bottom: 4px solid var(--p-dark); padding-bottom: 10px; font-size: 1.4rem; }
    
    .form-group { margin-bottom: 12px; }
    .form-group label { display: block; font-weight: 900; font-size: 0.7rem; margin-bottom: 4px; }
    .form-group input, .form-group select { width: 100%; padding: 10px; border: 3px solid var(--p-dark); border-radius: 10px; font-weight: 800; font-size: 0.85rem; }
    
    .access-section { margin-top: 15px; }
    .access-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; background: #f8fafc; padding: 12px; border: 3px solid var(--p-dark); border-radius: 12px; }
    .check-item { display: flex; align-items: center; gap: 8px; font-weight: 800; font-size: 0.7rem; cursor: pointer; }
    .access-tag { background: #f1f5f9; border: 1px solid var(--p-dark); padding: 2px 8px; border-radius: 5px; font-size: 0.65rem; font-weight: 800; }

    .btn-main { display: flex; align-items: center; gap: 8px; background: var(--p-brand); color: #fff; border: 3px solid var(--p-dark); padding: 12px; border-radius: 12px; font-weight: 900; cursor: pointer; box-shadow: 4px 4px 0px var(--p-dark); }
    .btn-group { display: flex; gap: 15px; margin-top: 25px; }
    .btn-save { display: flex; align-items: center; justify-content: center; background: #22c55e; color: #fff; border: 3px solid var(--p-dark); padding: 12px; border-radius: 12px; font-weight: 900; cursor: pointer; flex: 1; }
    .btn-cancel { display: flex; align-items: center; justify-content: center; background: #ef4444; color: #fff; border: 3px solid var(--p-dark); padding: 12px; border-radius: 12px; font-weight: 900; cursor: pointer; flex: 1; }
    
    .btn-edit { background: #e0e7ff; border: 2px solid #6366f1; color: #6366f1; padding: 6px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; }
    .btn-del { background: #fee2e2; border: 2px solid #ef4444; color: #ef4444; padding: 6px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; }
    
    .badge { padding: 4px 10px; border: 2px solid var(--p-dark); border-radius: 8px; font-weight: 900; font-size: 0.65rem; box-shadow: 2px 2px 0px var(--p-dark); }
    .bg-admin { background: #facc15; }
    .bg-teknisi { background: #4ade80; }
</style>
@endsection