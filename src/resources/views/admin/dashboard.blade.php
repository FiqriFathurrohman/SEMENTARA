@extends('layouts.admin')
@section('title', 'Dashboard')

@section('admin_content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Total Teknisi</p>
        <h3 class="text-3xl font-black text-slate-800 mt-2">{{ \App\Models\User::where('role', 'teknisi')->count() }}</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">User Admin</p>
        <h3 class="text-3xl font-black text-slate-800 mt-2">{{ \App\Models\User::where('role', 'admin')->count() }}</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Job Hari Ini</p>
        <h3 class="text-3xl font-black text-indigo-600 mt-2">12</h3>
    </div>
    <div class="bg-indigo-600 p-6 rounded-3xl shadow-lg shadow-indigo-200">
        <p class="text-indigo-100 text-xs font-bold uppercase tracking-wider">Total Kas Labor</p>
        <h3 class="text-3xl font-black text-white mt-2">Rp 4.2M</h3>
    </div>
</div>

<div class="bg-white rounded-3xl border border-slate-200 p-8">
    <h3 class="font-bold text-slate-800 text-lg mb-4">Aktivitas Terakhir</h3>
    <p class="text-slate-400 text-sm">Belum ada aktivitas baru hari ini.</p>
</div>
@endsection