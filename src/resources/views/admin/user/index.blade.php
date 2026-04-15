@extends('layouts.admin')
@section('title', 'Manajemen Pengguna')

@section('admin_content')
<div x-data="{ openAdd: false }">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-black text-slate-800">Kelola Pengguna</h1>
        <button @click="openAdd = true" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
            + Tambah Akun Baru
        </button>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase">Nama & Email</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase">Role</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase">Dibuat</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $user)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-6 py-4">
                        <p class="font-bold text-slate-800">{{ $user->name }}</p>
                        <p class="text-xs text-slate-400">{{ $user->email }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-600' : 'bg-blue-100 text-blue-600' }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-2">
                            <button class="p-2 text-slate-400 hover:text-indigo-600 transition">✏️</button>
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus akun ini?')">
                                @csrf @method('DELETE')
                                <button class="p-2 text-slate-400 hover:text-red-600 transition {{ auth()->id() == $user->id ? 'hidden' : '' }}">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div x-show="openAdd" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4" x-cloak>
        <div @click.away="openAdd = false" class="bg-white w-full max-w-md rounded-[2rem] p-8 shadow-2xl">
            <h2 class="text-xl font-black text-slate-800 mb-6">Buat Akun FIZACORE</h2>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <input type="text" name="name" placeholder="Nama Lengkap" class="w-full p-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500" required>
                    <input type="email" name="email" placeholder="Email Kantor" class="w-full p-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500" required>
                    <select name="role" class="w-full p-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500">
                        <option value="teknisi">Teknisi</option>
                        <option value="admin">Admin</option>
                    </select>
                    <input type="password" name="password" placeholder="Password" class="w-full p-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500" required>
                </div>
                <div class="flex gap-3 mt-8">
                    <button type="button" @click="openAdd = false" class="flex-1 p-4 font-bold text-slate-400">Batal</button>
                    <button type="submit" class="flex-1 p-4 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection