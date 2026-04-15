@extends('layouts.app')

@section('title', 'Katalog Jasa (Labor)')

@section('content')
{{-- Pastikan x-data membungkus seluruh elemen modal dan form --}}
<div x-data="{ 
    openModal: false, 
    isEdit: false,
    form: { id: '', brand: '', unit_category: '', unit_type: '', job_level: 'MINOR', price_brand: 0, price_technician: 0 },
    
    formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(angka);
    },

    openAddModal() {
        this.isEdit = false;
        this.form = { id: '', brand: '', unit_category: '', unit_type: '', job_level: 'MINOR', price_brand: 0, price_technician: 0 };
        this.openModal = true;
    },
    
    openEditModal(labor) {
        this.isEdit = true;
        this.form = { ...labor };
        this.openModal = true;
    }
}" class="labor-main-container" x-cloak>

    {{-- HEADER --}}
    <div class="header-wrapper">
        <div class="header-text">
            <h1>MANAJEMEN <span class="text-green">LABOR</span></h1>
            <p>Kelola rincian jasa brand dan pembagian teknisi.</p>
        </div>
        <button @click="openAddModal()" class="btn-primary-neubrutal">
            TAMBAH DATA +
        </button>
    </div>

    {{-- TABLE --}}
    <div class="table-card-neubrutal">
        <div class="table-responsive">
            <table class="table-neubrutal">
                <thead>
                    <tr>
                        <th>Brand & Detail</th>
                        <th>Level</th>
                        <th>Labor Brand</th>
                        <th>Labor Teknisi</th>
                        <th>Profit Toko</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($labors as $labor)
                    <tr>
                        <td>
                            <div class="brand-title">{{ strtoupper($labor->brand) }}</div>
                            <div class="unit-subtext">{{ $labor->unit_category }} {{ $labor->unit_type }}</div>
                        </td>
                        <td>
                            <span class="badge-neubrutal {{ strtolower($labor->job_level) }}">
                                {{ $labor->job_level }}
                            </span>
                        </td>
                        <td class="price-text" x-text="formatRupiah({{ $labor->price_brand }})"></td>
                        <td class="price-text text-red" x-text="formatRupiah({{ $labor->price_technician }})"></td>
                        <td>
                            <div class="profit-tag" x-text="formatRupiah({{ $labor->price_brand - $labor->price_technician }})"></div>
                        </td>
                        <td>
                            <div class="action-flex">
                                <button @click="openEditModal({{ $labor }})" class="btn-icon edit">
                                    <i data-lucide="edit-3"></i>
                                </button>
                                <form action="{{ route('labors.destroy', $labor->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-icon delete">
                                        <i data-lucide="trash-2"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-row">Belum ada data labor tersimpan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL --}}
    <div x-show="openModal" class="modal-overlay" x-transition x-cloak style="display: none;">
        <div @click.away="openModal = false" class="modal-box">
            
            <div class="modal-header">
                <h2 x-text="isEdit ? 'EDIT RINCIAN LABOR' : 'TAMBAH LABOR BARU'"></h2>
                <button @click="openModal = false" class="close-btn">&times;</button>
            </div>

            {{-- FORM LOGIC: Gunakan isEdit untuk menentukan action --}}
            <form :action="isEdit ? `{{ url('labors') }}/${form.id}` : `{{ route('labors.store') }}`" method="POST">
                @csrf
                {{-- Method Spoofing untuk Update --}}
                <input type="hidden" name="_method" :value="isEdit ? 'PUT' : 'POST'">
                
                <div class="modal-form-grid">
                    <div class="full-width">
                        <label class="label-neubrutal">BRAND</label>
                        <select name="brand" x-model="form.brand" required class="input-neubrutal">
                            <option value="">-- Pilih Brand --</option>
                            @foreach($brands as $b)
                                <option value="{{ $b->name }}">{{ strtoupper($b->name) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="half-width">
                        <label class="label-neubrutal">KATEGORI</label>
                        <select name="unit_category" x-model="form.unit_category" required class="input-neubrutal">
                            <option value="">-- Pilih --</option>
                            <option value="TV">TV</option>
                            <option value="MESIN CUCI">MESIN CUCI</option>
                            <option value="AC">AC</option>
                            <option value="KULKAS">KULKAS</option>
                        </select>
                    </div>
                    <div class="half-width">
                        <label class="label-neubrutal">TYPE / SIZE</label>
                        <input type="text" name="unit_type" x-model="form.unit_type" placeholder="Contoh: 32, 43" class="input-neubrutal">
                    </div>

                    <div class="full-width">
                        <label class="label-neubrutal">LEVEL KERJA</label>
                        <select name="job_level" x-model="form.job_level" class="input-neubrutal">
                            <option value="MINOR">MINOR</option>
                            <option value="MAYOR">MAYOR</option>
                            <option value="INSTALASI">INSTALASI</option>
                        </select>
                    </div>

                    <div class="half-width price-card brand-bg">
                        <label class="label-neubrutal">DARI BRAND</label>
                        <input type="number" name="price_brand" x-model="form.price_brand" required class="input-price-clean">
                        <span class="rupiah-helper" x-text="formatRupiah(form.price_brand)"></span>
                    </div>

                    <div class="half-width price-card tech-bg">
                        <label class="label-neubrutal text-red">UNTUK TEKNISI</label>
                        <input type="number" name="price_technician" x-model="form.price_technician" required class="input-price-clean">
                        <span class="rupiah-helper" x-text="formatRupiah(form.price_technician)"></span>
                    </div>

                    <div class="modal-footer">
                        <button type="button" @click="openModal = false" class="btn-cancel">BATAL</button>
                        <button type="submit" class="btn-save">SIMPAN DATA</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Tambahkan CSS dan Script yang sama seperti sebelumnya di bawah --}}
<style>
    /* Tetap gunakan style neubrutalism kamu di sini */
    :root { --black: #000000; --white: #ffffff; --green: #22c55e; --red: #ef4444; --gray: #64748b; --soft-gray: #f1f5f9; }
    [x-cloak] { display: none !important; }
    .labor-main-container { padding: 20px; max-width: 1200px; margin: 0 auto; font-family: 'Inter', sans-serif; }
    .header-wrapper { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .header-text h1 { font-weight: 900; font-size: 2.5rem; margin: 0; letter-spacing: -2px; }
    .btn-primary-neubrutal { background: var(--green); color: white; padding: 15px 30px; border: 4px solid var(--black); border-radius: 12px; font-weight: 900; box-shadow: 6px 6px 0px var(--black); cursor: pointer; }
    .table-card-neubrutal { background: var(--white); border: 4px solid var(--black); border-radius: 24px; box-shadow: 12px 12px 0px var(--black); overflow: hidden; }
    .table-neubrutal { width: 100%; border-collapse: collapse; }
    .table-neubrutal thead { background: var(--black); color: var(--white); }
    .table-neubrutal th, .table-neubrutal td { padding: 18px 20px; border-bottom: 3px solid var(--black); }
    .profit-tag { display: inline-block; background: #dcfce7; color: #166534; padding: 6px 12px; border: 2px solid var(--black); border-radius: 8px; font-weight: 900; }
    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 10000; display: flex; align-items: center; justify-content: center; padding: 20px; backdrop-filter: blur(5px); }
    .modal-box { background: var(--white); border: 5px solid var(--black); border-radius: 30px; width: 100%; max-width: 580px; padding: 30px; box-shadow: 15px 15px 0px var(--black); }
    .input-neubrutal { width: 100%; padding: 12px; border: 3px solid var(--black); border-radius: 12px; font-weight: 700; }
    .input-price-clean { width: 100%; background: transparent; border: none; border-bottom: 2px solid var(--black); font-weight: 900; font-size: 1.5rem; outline: none; }
    .btn-save { flex: 2; padding: 15px; background: var(--green); color: white; border: 3px solid var(--black); border-radius: 12px; font-weight: 900; box-shadow: 4px 4px 0px var(--black); cursor: pointer; }
    .btn-cancel { flex: 1; padding: 15px; background: white; border: 3px solid var(--black); border-radius: 12px; font-weight: 900; cursor: pointer; }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof lucide !== 'undefined') { lucide.createIcons(); }
    });
</script>
@endsection