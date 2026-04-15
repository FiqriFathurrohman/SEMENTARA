@extends('layouts.app')

@section('title', 'Manajemen Brand')

@section('content')
<div x-data="{ openModal: false }" class="brand-container" style="display: grid; gap: 30px;">
    
    {{-- HEADER --}}
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="font-weight: 900; font-size: 2.5rem; margin: 0; letter-spacing: -2px;">DATABASE <span style="color: var(--p-brand);">BRAND</span></h1>
            <p style="font-weight: 700; color: #64748b;">Kelola merk elektronik dan status kemitraan</p>
        </div>
        
        <button @click="openModal = true" 
                style="padding: 15px 30px; background: var(--p-brand); border: 4px solid black; border-radius: 15px; color: white; font-weight: 900; cursor: pointer; box-shadow: 6px 6px 0px black; transition: 0.2s;"
                onmouseover="this.style.transform='translate(-3px, -3px)'; this.style.boxShadow='9px 9px 0px black'"
                onmouseout="this.style.transform='translate(0, 0)'; this.style.boxShadow='6px 6px 0px black'">
            TAMBAH BRAND +
        </button>
    </div>

    {{-- GRID BRAND --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px;">
        @forelse($brands as $brand)
            <div style="background: white; border: 4px solid black; border-radius: 20px; padding: 25px; box-shadow: 8px 8px 0px black; display: flex; justify-content: space-between; align-items: center; position: relative; overflow: hidden;">
                
                {{-- Indikator Status (is_active) --}}
                <div style="position: absolute; top: 0; left: 0; width: 8px; height: 100%; background: {{ $brand->is_active ? '#22c55e' : '#ef4444' }};"></div>

                <div style="padding-left: 10px;">
                    <span style="display: flex; align-items: center; gap: 5px; font-size: 0.7rem; font-weight: 800; color: #94a3b8; text-transform: uppercase; margin-bottom: 5px;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background: {{ $brand->is_active ? '#22c55e' : '#ef4444' }};"></span>
                        {{ $brand->is_active ? 'Aktif' : 'Non-Aktif' }}
                    </span>
                    <span style="font-size: 1.4rem; font-weight: 900; color: black; display: block;">{{ strtoupper($brand->name) }}</span>
                </div>

                <div style="display: flex; gap: 10px;">
                    {{-- Tombol Hapus --}}
                    <form action="{{ route('brands.destroy', $brand->id) }}" method="POST" onsubmit="return confirm('Hapus brand {{ $brand->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: #fee2e2; border: 2px solid black; padding: 10px; border-radius: 12px; cursor: pointer; color: #ef4444; transition: 0.2s;"
                                onmouseover="this.style.background='#fecaca'">
                            <i data-lucide="trash-2" style="width: 20px; height: 20px;"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 60px; background: white; border: 4px dashed #cbd5e1; border-radius: 24px;">
                <i data-lucide="package-open" style="width: 60px; height: 60px; color: #cbd5e1; margin-bottom: 15px;"></i>
                <p style="font-weight: 800; color: #64748b; font-size: 1.2rem;">Belum ada brand yang terdaftar.</p>
            </div>
        @endforelse
    </div>

    {{-- MODAL TAMBAH BRAND --}}
    <div x-show="openModal" 
         x-transition.opacity
         style="position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 2000; display: flex; align-items: center; justify-content: center; padding: 20px; backdrop-filter: blur(4px);">
        
        <div @click.away="openModal = false" 
             style="background: white; border: 5px solid black; border-radius: 30px; width: 100%; max-width: 500px; padding: 40px; box-shadow: 20px 20px 0px black;">
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h2 style="font-weight: 900; font-size: 2rem; margin: 0; letter-spacing: -1px;">BARU <span style="color: var(--p-brand);">BRAND</span></h2>
                <button @click="openModal = false" style="background: none; border: none; cursor: pointer;">
                    <i data-lucide="x" style="width: 35px; height: 35px; stroke-width: 3;"></i>
                </button>
            </div>

            <form action="{{ route('brands.store') }}" method="POST">
                @csrf
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 800; margin-bottom: 10px; font-size: 0.9rem;">NAMA BRAND</label>
                    <input type="text" name="name" placeholder="Misal: LG, SAMSUNG, SHARP" required autofocus
                           style="width: 100%; padding: 18px; border: 4px solid black; border-radius: 15px; font-size: 1.1rem; font-weight: 800; outline: none; transition: 0.2s;"
                           onfocus="this.style.borderColor='var(--p-brand)'"
                           onblur="this.style.borderColor='black'">
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: flex; align-items: center; gap: 10px; font-weight: 800; cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1" checked style="width: 20px; height: 20px; accent-color: var(--p-brand);">
                        Setel sebagai Aktif
                    </label>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <button type="button" @click="openModal = false"
                            style="padding: 18px; background: #f1f5f9; border: 4px solid black; border-radius: 15px; font-weight: 900; cursor: pointer; transition: 0.2s;">
                        BATAL
                    </button>
                    <button type="submit" 
                            style="padding: 18px; background: black; color: white; border: 4px solid black; border-radius: 15px; font-weight: 900; cursor: pointer; transition: 0.2s;">
                        SIMPAN
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>
@endsection